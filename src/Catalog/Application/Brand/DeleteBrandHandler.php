<?php

declare(strict_types=1);

namespace App\Catalog\Application\Brand;

use App\Catalog\Domain\Brand\BrandHasModels;
use App\Catalog\Domain\Brand\BrandId;
use App\Catalog\Domain\Brand\BrandModels;
use App\Catalog\Domain\Brand\BrandNotFound;
use App\Catalog\Domain\Brand\BrandRepository;

final readonly class DeleteBrandHandler
{
    public function __construct(
        private BrandRepository $brands,
        private BrandModels $models,
    ) {
    }

    /**
     * @throws BrandNotFound
     * @throws BrandHasModels
     */
    public function __invoke(DeleteBrand $command): void
    {
        $brand = $this->brands->get(BrandId::fromString($command->brandId));
        $brand->assertCanBeDeleted($this->models);

        $this->brands->remove($brand);
    }
}
