<?php

declare(strict_types=1);

namespace App\Catalog\Domain\Artist;

/**
 * An artist who performs songs cannot be deleted (AD-6).
 */
final class ArtistHasSongs extends \DomainException
{
    public static function artist(ArtistId $id): self
    {
        return new self(\sprintf('The artist "%s" performs songs: it cannot be deleted.', $id));
    }
}
