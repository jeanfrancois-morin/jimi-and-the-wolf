<?php

declare(strict_types=1);

namespace App\Catalog\Domain\Artist;

/**
 * Tells whether an artist plays in appearances: such an artist cannot be deleted (AD-6).
 */
interface ArtistAppearances
{
    public function hasAppearances(ArtistId $artistId): bool;
}
