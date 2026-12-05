<?php

declare(strict_types=1);

namespace App\Tests\Unit\Catalog\Fixture;

use App\Catalog\Domain\Slug\Slug;
use App\Catalog\Domain\Slug\SlugRegistry;
use App\Catalog\Domain\Slug\SlugScope;
use App\Catalog\Domain\Song\Song;
use App\Catalog\Domain\Song\SongId;
use App\Catalog\Domain\Song\SongNotFound;
use App\Catalog\Domain\Song\SongRepository;

/**
 * Songs in memory, which also answers for the slugs of the "song" scope.
 */
final class InMemorySongRepository implements SongRepository, SlugRegistry
{
    /** @var array<string, Song> indexed by id */
    private array $songs = [];

    public function add(Song $song): void
    {
        $this->songs[$song->id()->toString()] = $song;
    }

    public function get(SongId $id): Song
    {
        return $this->songs[$id->toString()] ?? throw SongNotFound::id($id);
    }

    public function remove(Song $song): void
    {
        unset($this->songs[$song->id()->toString()]);
    }

    public function isTaken(SlugScope $scope, Slug $slug): bool
    {
        foreach ($this->songs as $song) {
            if ($song->slug()->equals($slug)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @return list<Song>
     */
    public function all(): array
    {
        return array_values($this->songs);
    }
}
