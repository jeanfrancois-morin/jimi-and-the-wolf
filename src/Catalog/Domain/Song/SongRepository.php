<?php

declare(strict_types=1);

namespace App\Catalog\Domain\Song;

interface SongRepository
{
    /**
     * Adds a new song. The command bus transaction writes it.
     */
    public function add(Song $song): void;

    /**
     * @throws SongNotFound
     */
    public function get(SongId $id): Song;

    /**
     * Removes a song. The command bus transaction writes it.
     */
    public function remove(Song $song): void;
}
