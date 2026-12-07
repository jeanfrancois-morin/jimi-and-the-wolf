<?php

declare(strict_types=1);

namespace App\Catalog\Application\Song;

/**
 * Changes everything but the title of a song, which only changes through RenameSong (AD-10, story 1.12).
 */
final readonly class UpdateSong
{
    /**
     * @param string      $performerId the id of an Artist
     * @param string|null $album       blank or null when there is none
     */
    public function __construct(
        public string $songId,
        public string $performerId,
        public ?int $year = null,
        public ?string $album = null,
    ) {
    }
}
