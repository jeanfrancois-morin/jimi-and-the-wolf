<?php

declare(strict_types=1);

namespace App\Catalog\Application\Song;

use App\Catalog\Domain\Song\SongAppearances;
use App\Catalog\Domain\Song\SongHasAppearances;
use App\Catalog\Domain\Song\SongId;
use App\Catalog\Domain\Song\SongNotFound;
use App\Catalog\Domain\Song\SongRepository;

final readonly class DeleteSongHandler
{
    public function __construct(
        private SongRepository $songs,
        private SongAppearances $appearances,
    ) {
    }

    /**
     * @throws SongNotFound
     * @throws SongHasAppearances
     */
    public function __invoke(DeleteSong $command): void
    {
        $song = $this->songs->get(SongId::fromString($command->songId));
        $song->assertCanBeDeleted($this->appearances);

        $this->songs->remove($song);
    }
}
