<?php

declare(strict_types=1);

namespace App\Tests\Integration\Catalog;

use App\Catalog\Infrastructure\Admin\BrandNames;
use Doctrine\DBAL\Connection;
use PHPUnit\Framework\Attributes\CoversClass;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Uid\UuidV7;

/**
 * BrandNames reads the brands once per request, and forgets them between the requests of the
 * FrankenPHP worker (services_resetter).
 */
#[CoversClass(BrandNames::class)]
final class BrandNamesTest extends KernelTestCase
{
    public function testABrandAddedAfterAReadAppearsOnceTheServicesAreReset(): void
    {
        self::bootKernel();
        $container = self::getContainer();
        $connection = $container->get(Connection::class);
        $connection->executeStatement('TRUNCATE model, brand');
        $brandNames = $container->get(BrandNames::class);

        self::assertSame([], $brandNames->choices());

        $id = (string) new UuidV7();
        $connection->insert('brand', ['id' => $id, 'name' => 'Gibson', 'slug' => 'gibson', 'presentation' => '', 'status' => 'draft']);
        self::assertSame([], $brandNames->choices());

        $container->get('services_resetter')->reset();

        self::assertSame(['Gibson' => $id], $brandNames->choices());
    }
}
