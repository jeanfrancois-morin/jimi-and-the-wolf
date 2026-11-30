<?php

declare(strict_types=1);

namespace App\Catalog\Application\Brand;

final readonly class CreateBrand
{
    public function __construct(
        public string $brandId,
        public string $name,
        public string $presentation = '',
    ) {
    }
}
