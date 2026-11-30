<?php

declare(strict_types=1);

namespace App\Identity\Domain;

final class IdentifierAlreadyTaken extends \DomainException
{
    public static function identifier(string $identifier): self
    {
        return new self(\sprintf('The identifier "%s" is already taken.', $identifier));
    }
}
