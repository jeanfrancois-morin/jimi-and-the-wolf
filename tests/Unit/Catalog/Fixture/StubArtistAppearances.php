<?php

declare(strict_types=1);

namespace App\Tests\Unit\Catalog\Fixture;

use App\Catalog\Domain\Artist\ArtistAppearances;
use App\Catalog\Domain\Artist\ArtistId;

/**
 * Answers for the artists given as playing in appearances.
 */
final readonly class StubArtistAppearances implements ArtistAppearances
{
    /** @var list<string> */
    private array $artistIdsWithAppearances;

    public function __construct(ArtistId ...$artistIdsWithAppearances)
    {
        $this->artistIdsWithAppearances = array_map(static fn (ArtistId $id): string => $id->toString(), array_values($artistIdsWithAppearances));
    }

    public function hasAppearances(ArtistId $artistId): bool
    {
        return \in_array($artistId->toString(), $this->artistIdsWithAppearances, true);
    }
}
