<?php

declare(strict_types=1);

namespace App\Catalog\Application\Brand;

/**
 * Changes the presentation of a brand. Its name only changes through RenameBrand (AD-10, story 1.12).
 */
final readonly class UpdateBrand
{
    public function __construct(
        public string $brandId,
        public string $presentation = '',
    ) {
    }
}
