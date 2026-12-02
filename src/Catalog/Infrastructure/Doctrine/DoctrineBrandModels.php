<?php

declare(strict_types=1);

namespace App\Catalog\Infrastructure\Doctrine;

use App\Catalog\Domain\Brand\BrandId;
use App\Catalog\Domain\Brand\BrandModels;
use Doctrine\DBAL\Connection;

/**
 * Looks for a model of the brand in the database. The foreign key fk_model_brand refuses the
 * deletion as well.
 */
final readonly class DoctrineBrandModels implements BrandModels
{
    public function __construct(private Connection $connection)
    {
    }

    public function hasModels(BrandId $brandId): bool
    {
        return false !== $this->connection->fetchOne(
            'SELECT 1 FROM model WHERE brand_id = :brandId LIMIT 1',
            ['brandId' => $brandId->toString()],
        );
    }
}
