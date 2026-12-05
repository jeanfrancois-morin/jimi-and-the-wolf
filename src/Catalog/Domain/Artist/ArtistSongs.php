<?php

declare(strict_types=1);

namespace App\Catalog\Domain\Artist;

/**
 * Tells whether an artist performs songs: such an artist cannot be deleted (AD-6).
 */
interface ArtistSongs
{
    public function hasSongs(ArtistId $artistId): bool;
}
