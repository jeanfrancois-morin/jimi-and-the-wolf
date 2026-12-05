<?php

declare(strict_types=1);

namespace App\Tests\Unit\Catalog\Fixture;

use App\Catalog\Domain\Artist\ArtistId;
use App\Catalog\Domain\Artist\ArtistSongs;

/**
 * Answers for the artists given as performing songs.
 */
final readonly class StubArtistSongs implements ArtistSongs
{
    /** @var list<string> */
    private array $artistIdsWithSongs;

    public function __construct(ArtistId ...$artistIdsWithSongs)
    {
        $this->artistIdsWithSongs = array_map(static fn (ArtistId $id): string => $id->toString(), array_values($artistIdsWithSongs));
    }

    public function hasSongs(ArtistId $artistId): bool
    {
        return \in_array($artistId->toString(), $this->artistIdsWithSongs, true);
    }
}
