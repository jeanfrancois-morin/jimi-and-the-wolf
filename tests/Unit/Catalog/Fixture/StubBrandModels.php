<?php

declare(strict_types=1);

namespace App\Tests\Unit\Catalog\Fixture;

use App\Catalog\Domain\Brand\BrandId;
use App\Catalog\Domain\Brand\BrandModels;

/**
 * Answers for the brands given as making models.
 */
final readonly class StubBrandModels implements BrandModels
{
    /** @var list<string> */
    private array $brandIdsWithModels;

    public function __construct(BrandId ...$brandIdsWithModels)
    {
        $this->brandIdsWithModels = array_map(static fn (BrandId $id): string => $id->toString(), array_values($brandIdsWithModels));
    }

    public function hasModels(BrandId $brandId): bool
    {
        return \in_array($brandId->toString(), $this->brandIdsWithModels, true);
    }
}
