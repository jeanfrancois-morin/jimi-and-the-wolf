<?php

declare(strict_types=1);

namespace App\Catalog\Application\Song;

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
     */
    public function __invoke(CreateSong $command): void
    {
        $title = RecordName::normalize($command->title);
        $performer = $this->performers->get($command->performerId);
        $year = SongYear::fromNullable($command->year, (int) $this->clock->now()->format('Y'));
        $album = Song::normalizeAlbum($command->album);

        try {
            $slug = $this->slugs->uniqueSongSlug($title, $performer->name());
        } catch (UnsluggableText) {
            throw InvalidRecordName::noLetterOrDigit();
        }

        $this->songs->add(Song::create(SongId::fromString($command->songId), $title, $slug, $performer->id(), $year, $album));
    }
}
