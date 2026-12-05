<?php

declare(strict_types=1);

namespace App\Catalog\Domain\Artist;

/**
 * An artist who plays in appearances cannot be deleted (AD-6).
 */
final class ArtistHasAppearances extends \DomainException
{
    public static function artist(ArtistId $id): self
    {
        return new self(\sprintf('The artist "%s" plays in appearances: it cannot be deleted.', $id));
    }
}
