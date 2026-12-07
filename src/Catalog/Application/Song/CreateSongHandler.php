<?php

declare(strict_types=1);

namespace App\Catalog\Application\Song;

use App\Catalog\Domain\Artist\Artist;
use App\Catalog\Domain\Naming\InvalidRecordName;
use App\Catalog\Domain\Naming\RecordName;
use App\Catalog\Domain\Slug\SlugService;
use App\Catalog\Domain\Slug\UnsluggableText;
use App\Catalog\Domain\Song\InvalidSongAlbum;
use App\Catalog\Domain\Song\InvalidSongYear;
use App\Catalog\Domain\Song\Song;
use App\Catalog\Domain\Song\SongId;
use App\Catalog\Domain\Song\SongRepository;
use App\Catalog\Domain\Song\SongYear;
use App\Catalog\Domain\Song\UnknownSongPerformer;
use App\Shared\Application\Validation\InputChecks;
use App\Shared\Application\Validation\InvalidInput;
use Psr\Clock\ClockInterface;

/**
 * Creates a song with a unique slug (AD-10): its title if free ("crossroads"), else its title
 * and its performer ("crossroads-cream"), else a numeric suffix ("crossroads-cream-2").
 */
final readonly class CreateSongHandler
{
    public function __construct(
        private SongRepository $songs,
        private SongPerformers $performers,
        private SlugService $slugs,
        private ClockInterface $clock,
    ) {
    }

    /**
     * @throws InvalidRecordName
     * @throws UnknownSongPerformer
     * @throws InvalidSongYear
     * @throws InvalidSongAlbum
     * @throws InvalidInput         when several of the above are refused at once
     */
    public function __invoke(CreateSong $command): void
    {
        $checks = new InputChecks();
        $title = $checks->run(static fn (): string => RecordName::normalize($command->title));
        $performer = $checks->run(fn (): Artist => $this->performers->get($command->performerId));
        $year = $checks->run(fn (): ?SongYear => SongYear::fromNullable($command->year, (int) $this->clock->now()->format('Y')));
        $album = $checks->run(static fn (): ?string => Song::normalizeAlbum($command->album));
        $checks->throwIfAnyFailed();
        \assert(null !== $title && null !== $performer);

        try {
            $slug = $this->slugs->uniqueSongSlug($title, $performer->name());
        } catch (UnsluggableText) {
            throw InvalidRecordName::noLetterOrDigit();
        }

        $this->songs->add(Song::create(SongId::fromString($command->songId), $title, $slug, $performer->id(), $year, $album));
    }
}
