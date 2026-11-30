<?php

declare(strict_types=1);

namespace App\Tests\Architecture;

use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Process\Process;

/**
 * The layer rules of AD-2 are enforced: deptrac passes on the real tree and fails
 * on a fixture Domain class that imports Doctrine (Fixture/deptrac.yaml imports
 * the real layers and ruleset).
 */
#[CoversNothing]
final class DeptracTest extends TestCase
{
    private const string PROJECT_DIR = __DIR__.'/../..';

    public function testTheRealTreeRespectsTheLayers(): void
    {
        $process = $this->deptrac('deptrac.yaml');

        self::assertSame(0, $process->getExitCode(), $process->getOutput().$process->getErrorOutput());
    }

    public function testADomainClassImportingDoctrineFailsTheAnalysis(): void
    {
        $process = $this->deptrac('tests/Architecture/Fixture/deptrac.yaml');

        self::assertNotSame(0, $process->getExitCode(), 'deptrac must fail on an impure Domain class.');
        self::assertMatchesRegularExpression(
            '/ImpureAggregate\s+must not depend on\s+Doctrine\\\\ORM\\\\EntityManagerInterface/',
            $process->getOutput(),
        );
    }

    public function testADomainClassImportingSymfonyOutsideUidFailsTheAnalysis(): void
    {
        $process = $this->deptrac('tests/Architecture/Fixture/deptrac.yaml');
        $output = $process->getOutput();

        self::assertNotSame(0, $process->getExitCode(), 'deptrac must fail on a Domain class bound to Symfony.');
        self::assertMatchesRegularExpression(
            '/FrameworkBoundAggregate\s+must not depend on\s+Symfony\\\\Component\\\\Messenger\\\\MessageBusInterface/',
            $output,
        );
        self::assertDoesNotMatchRegularExpression('/must not depend on\s+Symfony\\\\Component\\\\Uid\\\\/', $output);
    }

    private function deptrac(string $configFile): Process
    {
        $process = new Process(
            [\PHP_BINARY, 'vendor/bin/deptrac', 'analyse', '--no-progress', '--no-cache', '--config-file='.$configFile],
            self::PROJECT_DIR,
        );
        $process->setTimeout(120);
        $process->run();

        return $process;
    }
}
