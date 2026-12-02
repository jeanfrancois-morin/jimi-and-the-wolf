<?php

declare(strict_types=1);

namespace App\Tests\Integration\Catalog;

use App\Catalog\Infrastructure\Doctrine\CatalogReferenceSchema;
use PHPUnit\Framework\Attributes\CoversClass;
use Symfony\Bundle\FrameworkBundle\Console\Application;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Tester\ApplicationTester;

/**
 * The schema built from the mapping, completed by CatalogReferenceSchema (reference list and
 * foreign keys), matches the migrated database: a migrations diff would be empty. The command
 * applies the schema filter of the migrations (doctrine_migration_versions is left out), which
 * the migrations bundle turns on from a console event: the whole application is run.
 */
#[CoversClass(CatalogReferenceSchema::class)]
final class SchemaInSyncTest extends KernelTestCase
{
    public function testTheMappingNeedsNoChangeToTheMigratedDatabase(): void
    {
        $application = new Application(self::bootKernel());
        $application->setAutoExit(false);
        $tester = new ApplicationTester($application);

        $tester->run(['command' => 'doctrine:schema:validate', '--skip-mapping' => true]);

        self::assertSame(Command::SUCCESS, $tester->getStatusCode(), $tester->getDisplay());
    }
}
