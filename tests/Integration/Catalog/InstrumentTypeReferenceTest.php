<?php

declare(strict_types=1);

namespace App\Tests\Integration\Catalog;

use App\Catalog\Domain\Model\InstrumentType;
use App\Catalog\Infrastructure\Doctrine\CatalogReferenceSchema;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Exception\ForeignKeyConstraintViolationException;
use PHPUnit\Framework\Attributes\CoversClass;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Uid\UuidV7;

/**
 * The instrument_type reference list written by the migrations (AD-10), and the foreign keys
 * that CatalogReferenceSchema adds to the schema of the mapping.
 */
#[CoversClass(CatalogReferenceSchema::class)]
final class InstrumentTypeReferenceTest extends KernelTestCase
{
    private Connection $connection;

    protected function setUp(): void
    {
        self::bootKernel();
        $this->connection = self::getContainer()->get(Connection::class);
        $this->connection->executeStatement('TRUNCATE model, brand');
    }

    public function testTheMigrationWritesTheSixTypesInTheOrderOfTheEnum(): void
    {
        self::assertSame(
            array_map(static fn (InstrumentType $type): string => $type->value, InstrumentType::cases()),
            $this->connection->fetchFirstColumn('SELECT slug FROM instrument_type ORDER BY position'),
        );
    }

    public function testTheDatabaseRefusesAModelOfAnUnknownType(): void
    {
        $brandId = (string) new UuidV7();
        $this->connection->insert('brand', ['id' => $brandId, 'name' => 'Gibson', 'slug' => 'gibson', 'presentation' => '', 'status' => 'draft']);

        $this->expectException(ForeignKeyConstraintViolationException::class);

        $this->insertModel($brandId, 'ukulele');
    }

    public function testTheDatabaseRefusesToDeleteABrandThatHasModels(): void
    {
        $brandId = (string) new UuidV7();
        $this->connection->insert('brand', ['id' => $brandId, 'name' => 'Gibson', 'slug' => 'gibson', 'presentation' => '', 'status' => 'draft']);
        $this->insertModel($brandId, 'basse');

        $this->expectException(ForeignKeyConstraintViolationException::class);

        $this->connection->delete('brand', ['id' => $brandId]);
    }

    private function insertModel(string $brandId, string $type): void
    {
        $this->connection->insert('model', [
            'id' => (string) new UuidV7(),
            'brand_id' => $brandId,
            'name' => 'Les Paul',
            'slug' => 'gibson-les-paul',
            'instrument_type' => $type,
            'production_start_year' => 1952,
            'article' => '',
            'status' => 'draft',
        ]);
    }
}
