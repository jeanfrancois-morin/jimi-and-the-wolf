<?php

declare(strict_types=1);

namespace App\Tests\Integration\ContentInstance;

use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\Process\Process;

/**
 * bin/content-instance (story 1.2), run against fake "docker" and "git" commands placed
 * first in PATH: they log their calls and can be told to fail.
 */
#[CoversNothing]
final class ContentInstanceScriptTest extends TestCase
{
    private const string SCRIPT = __DIR__.'/../../../bin/content-instance';
    private const string DATABASE = 'app_verif';
    private const string ENV_LOCAL = <<<'ENV'
        # Content instance used by the tests only.
        COMPOSE_PROJECT_NAME=jimi-verif
        HTTP_PORT=18080
        HTTPS_PORT=18443
        HTTP3_PORT=18443
        DATABASE_PORT=15432
        POSTGRES_DB="app_verif"

        ENV;

    private const string FAKE_DOCKER = <<<'SH'
        #!/bin/sh
        printf 'docker %s\n' "$*" >>"$FAKE_LOG"
        case "$*" in
        'volume inspect '*) exit "${FAKE_VOLUME_INSPECT_EXIT:-0}" ;;
        *' pg_dump '*) printf 'database-dump'; exit "${FAKE_PG_DUMP_EXIT:-0}" ;;
        *'pg_restore --list'*) cat >/dev/null; exit "${FAKE_PG_LIST_EXIT:-0}" ;;
        *'tar -tzf'*) cat >/dev/null; exit "${FAKE_TAR_LIST_EXIT:-0}" ;;
        *'-czf'*) printf 'uploads-archive'; exit "${FAKE_TAR_EXIT:-0}" ;;
        *' pg_restore '* | *'-xzf'*) printf 'stdin %s\n' "$(cat)" >>"$FAKE_LOG" ;;
        esac
        exit 0
        SH;

    private const string FAKE_GIT = <<<'SH'
        #!/bin/sh
        printf 'git %s\n' "$*" >>"$FAKE_LOG"
        case "$*" in
        *'rev-parse --abbrev-ref HEAD') echo "${FAKE_GIT_BRANCH:-main}" ;;
        *' pull '*) exit "${FAKE_GIT_PULL_EXIT:-0}" ;;
        esac
        exit 0
        SH;

    private Filesystem $filesystem;
    private string $root;

    protected function setUp(): void
    {
        $this->filesystem = new Filesystem();
        $this->root = $this->filesystem->tempnam(sys_get_temp_dir(), 'content-instance-');
        $this->filesystem->remove($this->root);

        $this->filesystem->copy(self::SCRIPT, $this->root.'/bin/content-instance');
        $this->filesystem->chmod($this->root.'/bin/content-instance', 0o755);
        $this->filesystem->dumpFile($this->root.'/fake-bin/docker', self::FAKE_DOCKER);
        $this->filesystem->dumpFile($this->root.'/fake-bin/git', self::FAKE_GIT);
        $this->filesystem->chmod([$this->root.'/fake-bin/docker', $this->root.'/fake-bin/git'], 0o755);
        $this->filesystem->dumpFile($this->root.'/.env.local', self::ENV_LOCAL);
        $this->filesystem->dumpFile($this->root.'/calls.log', '');
    }

    protected function tearDown(): void
    {
        $this->filesystem->remove($this->root);
    }

    public function testABackupHoldsTheDatabaseDumpAndTheImagesArchive(): void
    {
        $process = $this->runScript('backup');

        self::assertSame(0, $process->getExitCode(), $process->getErrorOutput());
        $backups = $this->backups();
        self::assertCount(1, $backups);
        self::assertMatchesRegularExpression('/^\d{8}T\d{6}Z$/', $backups[0]);

        $dir = $this->root.'/backups/'.$backups[0];
        self::assertSame('database-dump', file_get_contents($dir.'/'.self::DATABASE.'.dump'));
        self::assertSame('uploads-archive', file_get_contents($dir.'/uploads.tar.gz'));

        $compose = 'docker compose --env-file '.$this->root.'/.env.local -p jimi-verif'
            .' -f compose.yaml -f compose.override.yaml -f compose.content.yaml';
        self::assertStringContainsString(
            $compose.' exec -T database pg_dump -U app -d '.self::DATABASE.' --format=custom',
            $this->calls(),
        );
        self::assertStringContainsString($compose.' exec -T app sh -c ', $this->calls());
    }

    public function testAFailingDumpLeavesNoPartialBackup(): void
    {
        $process = $this->runScript('backup', ['FAKE_PG_DUMP_EXIT' => '1']);

        self::assertNotSame(0, $process->getExitCode());
        self::assertStringContainsString('pg_dump', $process->getErrorOutput());
        self::assertSame([], $this->backups());
    }

    public function testAFailingImagesArchiveLeavesNoPartialBackup(): void
    {
        $process = $this->runScript('backup', ['FAKE_TAR_EXIT' => '2']);

        self::assertNotSame(0, $process->getExitCode());
        self::assertSame([], $this->backups());
    }

    public function testAnUpdateOutsideMainNeitherBacksUpNorMigrates(): void
    {
        $process = $this->runScript('update', ['FAKE_GIT_BRANCH' => 'story/1-2-proteger-contenu-editorial-local']);

        self::assertNotSame(0, $process->getExitCode());
        self::assertStringContainsString('main', $process->getErrorOutput());
        self::assertStringNotContainsString('docker', $this->calls());
        self::assertStringNotContainsString('pull', $this->calls());
        self::assertSame([], $this->backups());
    }

    public function testAnUpdateStopsBeforeMigratingWhenTheBackupFails(): void
    {
        $process = $this->runScript('update', ['FAKE_PG_DUMP_EXIT' => '1']);

        self::assertNotSame(0, $process->getExitCode());
        self::assertStringContainsString('pg_dump', $this->calls());
        self::assertStringNotContainsString('doctrine:migrations:migrate', $this->calls());
        self::assertStringNotContainsString('pull', $this->calls());
    }

    public function testAnUpdateOnMainBacksUpBeforeMigrating(): void
    {
        $process = $this->runScript('update');

        self::assertSame(0, $process->getExitCode(), $process->getErrorOutput());
        $calls = $this->calls();
        $dump = strpos($calls, ' pg_dump ');
        $pull = strpos($calls, 'git -C '.$this->root.' pull --ff-only');
        $migrate = strpos($calls, 'bin/console doctrine:migrations:migrate');
        self::assertIsInt($dump);
        self::assertIsInt($pull);
        self::assertIsInt($migrate);
        self::assertLessThan($pull, $dump);
        self::assertLessThan($migrate, $pull);
        self::assertCount(1, $this->backups());
    }

    public function testAFailedUpdateNamesTheBackupToRestore(): void
    {
        $process = $this->runScript('update', ['FAKE_GIT_PULL_EXIT' => '1']);

        self::assertNotSame(0, $process->getExitCode());
        $backups = $this->backups();
        self::assertCount(1, $backups);
        self::assertStringContainsString('bin/content-instance restore '.$backups[0], $process->getErrorOutput());
        self::assertStringNotContainsString('doctrine:migrations:migrate', $this->calls());
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function fixturesFriendlyDatabases(): iterable
    {
        yield 'development' => ['app_verif_dev'];
        yield 'test' => ['app_test'];
        yield 'test with a ParaTest token' => ['app_test2'];
    }

    #[DataProvider('fixturesFriendlyDatabases')]
    public function testTheScriptRefusesADatabaseThatAcceptsFixtures(string $database): void
    {
        $this->filesystem->dumpFile(
            $this->root.'/.env.local',
            str_replace('POSTGRES_DB="app_verif"', 'POSTGRES_DB='.$database, self::ENV_LOCAL),
        );

        $process = $this->runScript('up');

        self::assertNotSame(0, $process->getExitCode());
        self::assertStringContainsString('POSTGRES_DB='.$database, $process->getErrorOutput());
        self::assertSame('', $this->calls());
    }

    public function testTheScriptRefusesToActWithoutEnvLocal(): void
    {
        $this->filesystem->remove($this->root.'/.env.local');

        $process = $this->runScript('up');

        self::assertNotSame(0, $process->getExitCode());
        self::assertStringContainsString('.env.local', $process->getErrorOutput());
        self::assertSame('', $this->calls());
    }

    public function testTheScriptRefusesToActWithoutComposeProjectName(): void
    {
        $this->filesystem->dumpFile(
            $this->root.'/.env.local',
            str_replace('COMPOSE_PROJECT_NAME=jimi-verif', '', self::ENV_LOCAL),
        );

        $process = $this->runScript('compose', [], 'ps');

        self::assertNotSame(0, $process->getExitCode());
        self::assertStringContainsString('COMPOSE_PROJECT_NAME', $process->getErrorOutput());
        self::assertSame('', $this->calls());
    }

    public function testUpCreatesTheMissingExternalVolumes(): void
    {
        $process = $this->runScript('up', ['FAKE_VOLUME_INSPECT_EXIT' => '1']);

        self::assertSame(0, $process->getExitCode(), $process->getErrorOutput());
        self::assertStringContainsString('docker volume create jimi-verif_content_database', $this->calls());
        self::assertStringContainsString('docker volume create jimi-verif_content_uploads', $this->calls());
        self::assertStringContainsString('compose.content.yaml up --wait', $this->calls());
    }

    public function testARestoreWithoutConfirmationChangesNothing(): void
    {
        $this->runScript('backup');
        $backup = $this->backups()[0];
        $this->filesystem->dumpFile($this->root.'/calls.log', '');

        $process = $this->runScript('restore', [], $backup, "non\n");

        self::assertNotSame(0, $process->getExitCode());
        self::assertSame('', $this->calls());
    }

    public function testAConfirmedRestoreReplacesTheDatabaseAndTheImages(): void
    {
        $this->runScript('backup');
        $backup = $this->backups()[0];
        // Distinct content: the restore must read the chosen backup, not the safety one.
        $this->filesystem->dumpFile($this->root.'/backups/'.$backup.'/'.self::DATABASE.'.dump', 'chosen-dump');
        $this->filesystem->dumpFile($this->root.'/backups/'.$backup.'/uploads.tar.gz', 'chosen-archive');
        $this->filesystem->dumpFile($this->root.'/calls.log', '');

        $process = $this->runScript('restore', [], $backup, "oui\n");

        self::assertSame(0, $process->getExitCode(), $process->getErrorOutput());
        $calls = $this->calls();
        $safety = array_values(array_filter($this->backups(), static fn (string $name): bool => str_ends_with($name, '-avant-restauration')));
        self::assertCount(1, $safety);
        self::assertStringContainsString('bin/content-instance restore '.$safety[0], $process->getOutput());
        $safetyDump = strpos($calls, ' pg_dump ');
        $drop = strpos($calls, 'dropdb');
        self::assertIsInt($safetyDump);
        self::assertIsInt($drop);
        self::assertLessThan($drop, $safetyDump);
        self::assertStringContainsString('dropdb -U app --if-exists --force '.self::DATABASE, $calls);
        self::assertStringContainsString('createdb -U app '.self::DATABASE, $calls);
        self::assertStringContainsString('pg_restore -U app -d '.self::DATABASE, $calls);
        self::assertStringContainsString("stdin chosen-dump\n", $calls);
        self::assertStringContainsString("stdin chosen-archive\n", $calls);
    }

    /**
     * @return iterable<string, array{array<string, string>}>
     */
    public static function unreadableBackups(): iterable
    {
        yield 'unreadable dump' => [['FAKE_PG_LIST_EXIT' => '1']];
        yield 'unreadable images archive' => [['FAKE_TAR_LIST_EXIT' => '2']];
    }

    /**
     * @param array<string, string> $env
     */
    #[DataProvider('unreadableBackups')]
    public function testAnUnreadableBackupChangesNothing(array $env): void
    {
        $this->runScript('backup');
        $backups = $this->backups();
        $this->filesystem->dumpFile($this->root.'/calls.log', '');

        $process = $this->runScript('restore', $env, $backups[0], "oui\n");

        self::assertNotSame(0, $process->getExitCode());
        self::assertStringContainsString('illisible', $process->getErrorOutput());
        self::assertStringNotContainsString('pg_dump', $this->calls());
        self::assertStringNotContainsString('dropdb', $this->calls());
        self::assertStringNotContainsString('-xzf', $this->calls());
        self::assertSame($backups, $this->backups());
    }

    public function testARestoreOfAnUnknownBackupIsRefused(): void
    {
        $process = $this->runScript('restore', [], '20000101T000000Z', "oui\n");

        self::assertNotSame(0, $process->getExitCode());
        self::assertSame('', $this->calls());
    }

    /**
     * @param array<string, string> $env
     */
    private function runScript(string $command, array $env = [], ?string $argument = null, ?string $input = null): Process
    {
        $process = new Process(
            null === $argument
                ? [$this->root.'/bin/content-instance', $command]
                : [$this->root.'/bin/content-instance', $command, $argument],
            $this->root,
            ['PATH' => $this->root.'/fake-bin:/usr/local/bin:/usr/bin:/bin', 'FAKE_LOG' => $this->root.'/calls.log'] + $env,
            $input,
        );
        $process->run();

        return $process;
    }

    private function calls(): string
    {
        return (string) file_get_contents($this->root.'/calls.log');
    }

    /**
     * @return list<string>
     */
    private function backups(): array
    {
        $entries = is_dir($this->root.'/backups') ? scandir($this->root.'/backups') : false;

        return false === $entries ? [] : array_values(array_diff($entries, ['.', '..']));
    }
}
