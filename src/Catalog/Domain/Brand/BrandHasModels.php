<?php

declare(strict_types=1);

namespace App\Catalog\Domain\Brand;

/**
 * A brand that still makes models cannot be deleted (AD-6).
 */
final class BrandHasModels extends \DomainException
{
    public static function brand(BrandId $id): self
    {
        return new self(\sprintf('The brand "%s" has models: it cannot be deleted.', $id));
    }
}
