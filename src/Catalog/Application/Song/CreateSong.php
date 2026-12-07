<?php

declare(strict_types=1);

namespace App\Catalog\Application\Song;

final readonly class CreateSong
{
    /**
     * @param string      $performerId the id of an Artist
     * @param string|null $album       blank or null when there is none
     */
    public function __construct(
        public string $songId,
        public string $title,
        public string $performerId,
        public ?int $year = null,
        public ?string $album = null,
    ) {
    }
}
