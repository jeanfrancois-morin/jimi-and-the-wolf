<?php

declare(strict_types=1);

namespace App\Catalog\Domain\Brand;

final class BrandNotFound extends \DomainException
{
    public static function id(BrandId $id): self
    {
        return new self(\sprintf('No brand has the id "%s".', $id));
    }
}
