<?php

declare(strict_types=1);

namespace App\Catalog\Application\Model;

use App\Catalog\Domain\Brand\Brand;
use App\Catalog\Domain\Brand\BrandId;
use App\Catalog\Domain\Brand\BrandNotFound;
use App\Catalog\Domain\Brand\BrandRepository;
use App\Catalog\Domain\Model\UnknownModelBrand;
use App\Shared\Domain\InvalidAggregateId;

/**
 * Finds the brand chosen in a model command.
 */
final readonly class ModelBrands
{
    public function __construct(private BrandRepository $brands)
    {
    }

    /**
     * @throws UnknownModelBrand
     */
    public function get(string $brandId): Brand
    {
        try {
            return $this->brands->get(BrandId::fromString($brandId));
        } catch (InvalidAggregateId|BrandNotFound) {
            throw UnknownModelBrand::reference($brandId);
        }
    }
}
