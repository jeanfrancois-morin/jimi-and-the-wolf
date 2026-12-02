<?php

declare(strict_types=1);

namespace App\Catalog\Domain\Model;

final class UnknownInstrumentType extends \DomainException
{
    public static function slug(string $slug): self
    {
        return new self(\sprintf('"%s" is not a type of instrument.', $slug));
    }
}
