<?php

declare(strict_types=1);

namespace App\Catalog\Domain\Brand;

/**
 * Tells whether a brand still makes models: such a brand cannot be deleted (AD-6).
 */
interface BrandModels
{
    public function hasModels(BrandId $brandId): bool;
}
