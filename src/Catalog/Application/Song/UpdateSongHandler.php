<?php

declare(strict_types=1);

namespace App\Catalog\Application\Song;

use App\Catalog\Domain\Song\InvalidSongAlbum;
use App\Catalog\Domain\Song\InvalidSongYear;
use App\Catalog\Domain\Song\SongId;
use App\Catalog\Domain\Song\SongNotFound;
use App\Catalog\Domain\Song\SongRepository;
use App\Catalog\Domain\Song\SongYear;
use App\Catalog\Domain\Song\UnknownSongPerformer;
use Psr\Clock\ClockInterface;

final readonly class UpdateSongHandler
{
    public function __construct(
        private SongRepository $songs,
        private SongPerformers $performers,
        private ClockInterface $clock,
    ) {
    }

    /**
     * @throws SongNotFound
     * @throws UnknownSongPerformer
     * @throws InvalidSongYear
     * @throws InvalidSongAlbum
     */
    public function __invoke(UpdateSong $command): void
    {
        $song = $this->songs->get(SongId::fromString($command->songId));

        $song->changeDetails(
            $this->performers->get($command->performerId)->id(),
            SongYear::fromNullable($command->year, (int) $this->clock->now()->format('Y')),
            $command->album,
        );
    }
}
