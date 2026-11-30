<?php

declare(strict_types=1);

namespace App\Catalog\Application\Brand;

use App\Catalog\Application\RichText\RichTextSanitizer;
use App\Catalog\Domain\Brand\BrandId;
use App\Catalog\Domain\Brand\BrandNotFound;
use App\Catalog\Domain\Brand\BrandRepository;

final readonly class UpdateBrandHandler
{
    public function __construct(
        private BrandRepository $brands,
        private RichTextSanitizer $sanitizer,
    ) {
    }

    /**
     * @throws BrandNotFound
     */
    public function __invoke(UpdateBrand $command): void
    {
        $this->brands->get(BrandId::fromString($command->brandId))
            ->changePresentation($this->sanitizer->sanitize($command->presentation));
    }
}
