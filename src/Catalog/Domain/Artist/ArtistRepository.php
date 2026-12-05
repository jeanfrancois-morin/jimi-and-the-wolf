<?php

declare(strict_types=1);

namespace App\Catalog\Domain\Artist;

interface ArtistRepository
{
    /**
     * Adds a new artist. The command bus transaction writes it.
     */
    public function add(Artist $artist): void;

    /**
     * @throws ArtistNotFound
     */
    public function get(ArtistId $id): Artist;

    /**
     * Removes an artist. The command bus transaction writes it.
     */
    public function remove(Artist $artist): void;
}
