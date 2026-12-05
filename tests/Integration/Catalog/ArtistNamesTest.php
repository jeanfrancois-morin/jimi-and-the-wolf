<?php

declare(strict_types=1);

namespace App\Tests\Integration\Catalog;

use App\Catalog\Infrastructure\Admin\ArtistNames;
use Doctrine\DBAL\Connection;
use PHPUnit\Framework\Attributes\CoversClass;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Uid\UuidV7;

/**
 * ArtistNames reads the artists once per request, and forgets them between the requests of the
 * FrankenPHP worker (services_resetter).
 */
#[CoversClass(ArtistNames::class)]
final class ArtistNamesTest extends KernelTestCase
{
    public function testAnArtistAddedAfterAReadAppearsOnceTheServicesAreReset(): void
    {
        self::bootKernel();
        $container = self::getContainer();
        $connection = $container->get(Connection::class);
        $connection->executeStatement('TRUNCATE song, artist');
        $artistNames = $container->get(ArtistNames::class);

        self::assertSame([], $artistNames->choices());

        $id = (string) new UuidV7();
        $connection->insert('artist', ['id' => $id, 'name' => 'Cream', 'slug' => 'cream']);
        self::assertSame([], $artistNames->choices());

        $container->get('services_resetter')->reset();

        self::assertSame(['Cream' => $id], $artistNames->choices());
    }
}
