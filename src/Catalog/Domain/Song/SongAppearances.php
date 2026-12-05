<?php

declare(strict_types=1);

namespace App\Catalog\Domain\Song;

/**
 * Tells whether a song is played in appearances: such a song cannot be deleted (AD-6).
 */
interface SongAppearances
{
    public function hasAppearances(SongId $songId): bool;
}
