<?php

declare(strict_types=1);

namespace App\Catalog\Application\Song;

use App\Catalog\Domain\Artist\Artist;
use App\Catalog\Domain\Artist\ArtistId;
use App\Catalog\Domain\Artist\ArtistNotFound;
use App\Catalog\Domain\Artist\ArtistRepository;
use App\Catalog\Domain\Song\UnknownSongPerformer;
use App\Shared\Domain\InvalidAggregateId;

/**
 * Finds the artist chosen as the performer in a song command.
 */
final readonly class SongPerformers
{
    public function __construct(private ArtistRepository $artists)
    {
    }

    /**
     * @throws UnknownSongPerformer
     */
    public function get(string $artistId): Artist
    {
        try {
            return $this->artists->get(ArtistId::fromString($artistId));
        } catch (InvalidAggregateId|ArtistNotFound) {
            throw UnknownSongPerformer::reference($artistId);
        }
    }
}
