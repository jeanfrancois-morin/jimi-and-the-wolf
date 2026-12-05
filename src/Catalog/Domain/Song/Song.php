<?php

declare(strict_types=1);

namespace App\Catalog\Domain\Song;

use App\Catalog\Domain\Artist\ArtistId;
use App\Catalog\Domain\Naming\InvalidRecordName;
use App\Catalog\Domain\Naming\RecordName;
use App\Catalog\Domain\Slug\Slug;
use App\Shared\Domain\AggregateRoot;

/**
 * A song, performed by an artist it knows by id only (AD-3). Neither a status nor an image
 * (AD-8, AD-16). The year and the album are optional. The title and the slug only change
 * through RenameSong (AD-10, story 1.12), even when the performer changes.
 */
class Song extends AggregateRoot
{
    public const int TITLE_MAX_LENGTH = RecordName::MAX_LENGTH;
    public const int ALBUM_MAX_LENGTH = RecordName::MAX_LENGTH;

    private function __construct(
        private string $id,
        private string $title,
        private string $slug,
        private string $performerId,
        private ?int $year,
        private ?string $album,
    ) {
    }

    /**
     * @param string      $title normalized here (RecordName::normalize()), whatever the caller did
     * @param string|null $album normalized here as well; blank gives null
     *
     * @throws InvalidRecordName
     * @throws InvalidSongAlbum
     */
    public static function create(SongId $id, string $title, Slug $slug, ArtistId $performerId, ?SongYear $year, ?string $album): self
    {
        return new self(
            $id->toString(),
            RecordName::normalize($title),
            $slug->toString(),
            $performerId->toString(),
            $year?->toInt(),
            self::normalizeAlbum($album),
        );
    }

    /**
     * Follows the rules of RecordName; a blank album is no album.
     *
     * @throws InvalidSongAlbum
     */
    public static function normalizeAlbum(?string $album): ?string
    {
        if (null === $album || '' === trim($album)) {
            return null;
        }

        try {
            return RecordName::normalize($album);
        } catch (InvalidRecordName $exception) {
            // Only whitespace outside trim() (no-break spaces…) is left: no album either.
            if (InvalidRecordName::EMPTY === $exception->getCode()) {
                return null;
            }

            throw InvalidSongAlbum::because($exception);
        }
    }

    /**
     * Everything but the title, which only changes through RenameSong (AD-10).
     *
     * @throws InvalidSongAlbum
     */
    public function changeDetails(ArtistId $performerId, ?SongYear $year, ?string $album): void
    {
        $album = self::normalizeAlbum($album);

        $this->performerId = $performerId->toString();
        $this->year = $year?->toInt();
        $this->album = $album;
    }

    /**
     * A song played in appearances cannot be deleted (AD-6).
     *
     * @throws SongHasAppearances
     */
    public function assertCanBeDeleted(SongAppearances $appearances): void
    {
        if ($appearances->hasAppearances($this->id())) {
            throw SongHasAppearances::song($this->id());
        }
    }

    public function id(): SongId
    {
        return SongId::fromString($this->id);
    }

    public function title(): string
    {
        return $this->title;
    }

    public function slug(): Slug
    {
        return Slug::fromString($this->slug);
    }

    public function performerId(): ArtistId
    {
        return ArtistId::fromString($this->performerId);
    }

    public function year(): ?int
    {
        return $this->year;
    }

    public function album(): ?string
    {
        return $this->album;
    }
}
