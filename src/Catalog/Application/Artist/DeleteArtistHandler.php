<?php

declare(strict_types=1);

namespace App\Catalog\Application\Artist;

use App\Catalog\Domain\Artist\ArtistAppearances;
use App\Catalog\Domain\Artist\ArtistHasAppearances;
use App\Catalog\Domain\Artist\ArtistHasSongs;
use App\Catalog\Domain\Artist\ArtistId;
use App\Catalog\Domain\Artist\ArtistNotFound;
use App\Catalog\Domain\Artist\ArtistRepository;
use App\Catalog\Domain\Artist\ArtistSongs;

final readonly class DeleteArtistHandler
{
    public function __construct(
        private ArtistRepository $artists,
        private ArtistAppearances $appearances,
        private ArtistSongs $songs,
    ) {
    }

    /**
     * @throws ArtistNotFound
     * @throws ArtistHasAppearances
     * @throws ArtistHasSongs
     */
    public function __invoke(DeleteArtist $command): void
    {
        $artist = $this->artists->get(ArtistId::fromString($command->artistId));
        $artist->assertCanBeDeleted($this->appearances, $this->songs);

        $this->artists->remove($artist);
    }
}
