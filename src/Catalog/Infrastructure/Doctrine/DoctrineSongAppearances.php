<?php

declare(strict_types=1);

namespace App\Catalog\Infrastructure\Doctrine;

use App\Catalog\Domain\Song\SongAppearances;
use App\Catalog\Domain\Song\SongId;

/**
 * Appearances do not exist yet: no song has any. Story 1.7 replaces this with a query on the appearance table.
 */
final readonly class DoctrineSongAppearances implements SongAppearances
{
    public function hasAppearances(SongId $songId): bool
    {
        return false;
    }
}
