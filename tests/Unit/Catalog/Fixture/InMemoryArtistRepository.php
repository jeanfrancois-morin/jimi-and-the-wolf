<?php

declare(strict_types=1);

namespace App\Tests\Unit\Catalog\Fixture;

use App\Catalog\Domain\Artist\Artist;
use App\Catalog\Domain\Artist\ArtistId;
use App\Catalog\Domain\Artist\ArtistNotFound;
use App\Catalog\Domain\Artist\ArtistRepository;
use App\Catalog\Domain\Slug\Slug;
use App\Catalog\Domain\Slug\SlugRegistry;
use App\Catalog\Domain\Slug\SlugScope;

/**
 * Artists in memory, which also answers for the slugs of the "artist" scope.
 */
final class InMemoryArtistRepository implements ArtistRepository, SlugRegistry
{
    /** @var array<string, Artist> indexed by id */
    private array $artists = [];

    public function add(Artist $artist): void
    {
        $this->artists[$artist->id()->toString()] = $artist;
    }

    public function get(ArtistId $id): Artist
    {
        return $this->artists[$id->toString()] ?? throw ArtistNotFound::id($id);
    }

    public function remove(Artist $artist): void
    {
        unset($this->artists[$artist->id()->toString()]);
    }

    public function isTaken(SlugScope $scope, Slug $slug): bool
    {
        foreach ($this->artists as $artist) {
            if ($artist->slug()->equals($slug)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @return list<Artist>
     */
    public function all(): array
    {
        return array_values($this->artists);
    }
}
