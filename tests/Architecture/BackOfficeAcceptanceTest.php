<?php

declare(strict_types=1);

namespace App\Tests\Architecture;

use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\TestCase;

/**
 * Acceptance criteria of the back-office stories checked on the source tree:
 * colors live in tokens.css only, roles are read in three places only (AD-7, story 1.3),
 * and the EasyAdmin controllers never write the entities themselves (AD-6, story 1.4).
 */
#[CoversNothing]
final class BackOfficeAcceptanceTest extends TestCase
{
    private const string ROOT = __DIR__.'/../..';

    public function testNoHexColorOutsideTheTokens(): void
    {
        $offenders = $this->filesMatching(
            ['assets', 'templates'],
            '/#[0-9A-Fa-f]{3,6}\b/',
            ['assets/styles/tokens.css'],
            ['assets/vendor/'],
        );

        self::assertSame([], $offenders, 'Colors belong in assets/styles/tokens.css only.');
    }

    public function testRolesAreReadByTheSecurityAdaptersOnly(): void
    {
        $offenders = $this->filesMatching(
            ['src', 'templates'],
            '/getRoles\(|ROLE_AUTHOR/',
            [
                'src/Identity/Domain/Role.php',
                'src/Identity/Infrastructure/Security/SecurityUser.php',
                'src/Identity/Infrastructure/Security/BackOfficeVoter.php',
            ],
        );

        self::assertSame([], $offenders, 'Access decisions go through isGranted() and a voter.');
    }

    public function testTheBackOfficeControllersSendCommandsOnly(): void
    {
        $offenders = [];
        foreach (glob(self::ROOT.'/src/*/Infrastructure/Admin', \GLOB_ONLYDIR) ?: [] as $directory) {
            $offenders = [...$offenders, ...$this->filesMatching(
                [substr($directory, \strlen(self::ROOT.'/'))],
                '/->(persist|flush)\(/',
                [],
            )];
        }

        self::assertSame([], $offenders, 'EasyAdmin is an adapter: it dispatches a command, never persist() nor flush().');
    }

    /**
     * @param list<string> $directories relative to the project root
     * @param list<string> $allowed     files allowed to match, relative to the project root
     * @param list<string> $skipped     path prefixes not scanned
     *
     * @return list<string> the matching files, relative to the project root
     */
    private function filesMatching(array $directories, string $pattern, array $allowed, array $skipped = []): array
    {
        $offenders = [];
        foreach ($directories as $directory) {
            $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator(
                self::ROOT.'/'.$directory,
                \FilesystemIterator::SKIP_DOTS,
            ));

            foreach ($files as $file) {
                if (!$file instanceof \SplFileInfo || !$file->isFile()) {
                    continue;
                }

                $relativePath = $directory.substr($file->getPathname(), \strlen(self::ROOT.'/'.$directory));
                if (\in_array($relativePath, $allowed, true)) {
                    continue;
                }
                foreach ($skipped as $prefix) {
                    if (str_starts_with($relativePath, $prefix)) {
                        continue 2;
                    }
                }

                if (1 === preg_match($pattern, (string) file_get_contents($file->getPathname()))) {
                    $offenders[] = $relativePath;
                }
            }
        }

        sort($offenders);

        return $offenders;
    }
}
