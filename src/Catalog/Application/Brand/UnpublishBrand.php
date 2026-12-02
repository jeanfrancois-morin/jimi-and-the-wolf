<?php

declare(strict_types=1);

namespace App\Catalog\Application\Brand;

final readonly class UnpublishBrand
{
    public function __construct(public string $brandId)
    {
    }
}
