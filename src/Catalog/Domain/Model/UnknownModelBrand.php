<?php

declare(strict_types=1);

namespace App\Catalog\Domain\Model;

/**
 * The brand chosen for a model does not exist (any more).
 */
final class UnknownModelBrand extends \DomainException
{
    public static function reference(string $brandId): self
    {
        return new self(\sprintf('No brand has the id "%s".', $brandId));
    }
}
