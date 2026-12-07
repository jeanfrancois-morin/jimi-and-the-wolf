<?php

declare(strict_types=1);

namespace App\Catalog\Application\Song;

use App\Catalog\Domain\Artist\Artist;
use App\Catalog\Domain\Song\InvalidSongAlbum;
use App\Catalog\Domain\Song\InvalidSongYear;
use App\Catalog\Domain\Song\Song;
use App\Catalog\Domain\Song\SongId;
use App\Catalog\Domain\Song\SongNotFound;
use App\Catalog\Domain\Song\SongRepository;
use App\Catalog\Domain\Song\SongYear;
use App\Catalog\Domain\Song\UnknownSongPerformer;
use App\Shared\Application\Validation\InputChecks;
use App\Shared\Application\Validation\InvalidInput;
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
     * @throws InvalidInput         when several of the above are refused at once
     */
    public function __invoke(UpdateSong $command): void
    {
        $song = $this->songs->get(SongId::fromString($command->songId));

        $checks = new InputChecks();
        $performer = $checks->run(fn (): Artist => $this->performers->get($command->performerId));
        $year = $checks->run(fn (): ?SongYear => SongYear::fromNullable($command->year, (int) $this->clock->now()->format('Y')));
        $album = $checks->run(static fn (): ?string => Song::normalizeAlbum($command->album));
        $checks->throwIfAnyFailed();
        \assert(null !== $performer);

        $song->changeDetails($performer->id(), $year, $album);
    }
}
