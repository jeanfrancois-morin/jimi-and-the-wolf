<?php

declare(strict_types=1);

namespace App\Catalog\Infrastructure\Doctrine;

use App\Catalog\Domain\Brand\BrandId;
use App\Catalog\Domain\Brand\BrandModels;

/**
 * Models do not exist yet: no brand has any. Story 1.5 replaces this with a query on the model table.
 */
final readonly class DoctrineBrandModels implements BrandModels
{
    public function hasModels(BrandId $brandId): bool
    {
        return false;
    }
}
