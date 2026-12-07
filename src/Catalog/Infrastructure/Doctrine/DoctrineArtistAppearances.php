<?php

declare(strict_types=1);

namespace App\Catalog\Infrastructure\Doctrine;

use App\Catalog\Domain\Artist\ArtistAppearances;
use App\Catalog\Domain\Artist\ArtistId;

/**
 * Appearances do not exist yet: no artist plays in any. Story 1.7 replaces this with a query on the appearances.
 */
final readonly class DoctrineArtistAppearances implements ArtistAppearances
{
    public function hasAppearances(ArtistId $artistId): bool
    {
        return false;
    }
}
