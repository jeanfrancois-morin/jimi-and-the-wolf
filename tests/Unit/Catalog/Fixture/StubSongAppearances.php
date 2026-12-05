<?php

declare(strict_types=1);

namespace App\Tests\Unit\Catalog\Fixture;

use App\Catalog\Domain\Song\SongAppearances;
use App\Catalog\Domain\Song\SongId;

/**
 * Answers for the songs given as heard in appearances.
 */
final readonly class StubSongAppearances implements SongAppearances
{
    /** @var list<string> */
    private array $songIdsWithAppearances;

    public function __construct(SongId ...$songIdsWithAppearances)
    {
        $this->songIdsWithAppearances = array_map(static fn (SongId $id): string => $id->toString(), array_values($songIdsWithAppearances));
    }

    public function hasAppearances(SongId $songId): bool
    {
        return \in_array($songId->toString(), $this->songIdsWithAppearances, true);
    }
}
