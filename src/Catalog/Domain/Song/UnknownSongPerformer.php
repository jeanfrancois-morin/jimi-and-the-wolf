<?php

declare(strict_types=1);

namespace App\Catalog\Domain\Song;

/**
 * The artist chosen as the performer of a song does not exist (any more).
 */
final class UnknownSongPerformer extends \DomainException
{
    public static function reference(string $artistId): self
    {
        return new self(\sprintf('No artist has the id "%s".', $artistId));
    }
}
