<?php

declare(strict_types=1);

namespace App\Catalog\Domain\Artist;

use App\Catalog\Domain\Naming\InvalidRecordName;
use App\Catalog\Domain\Naming\RecordName;
use App\Catalog\Domain\Slug\Slug;
use App\Shared\Domain\AggregateRoot;

/**
 * A band or a person who performs songs or plays in appearances (AD-4): one list of artists,
 * whose roles are never stored but deduced from their songs and appearances. Neither a status
 * nor an image (AD-8, AD-16), no link with a User. The name and the slug only change through
 * RenameArtist (AD-10, story 1.12).
 */
class Artist extends AggregateRoot
{
    public const int NAME_MAX_LENGTH = RecordName::MAX_LENGTH;

    private function __construct(
        private string $id,
        private string $name,
        private string $slug,
    ) {
    }

    /**
     * @param string $name normalized here (RecordName::normalize()), whatever the caller did
     *
     * @throws InvalidRecordName
     */
    public static function create(ArtistId $id, string $name, Slug $slug): self
    {
        return new self($id->toString(), RecordName::normalize($name), $slug->toString());
    }

    /**
     * An artist who plays in appearances or performs songs cannot be deleted (AD-6).
     *
     * @throws ArtistHasAppearances
     * @throws ArtistHasSongs
     */
    public function assertCanBeDeleted(ArtistAppearances $appearances, ArtistSongs $songs): void
    {
        if ($appearances->hasAppearances($this->id())) {
            throw ArtistHasAppearances::artist($this->id());
        }

        if ($songs->hasSongs($this->id())) {
            throw ArtistHasSongs::artist($this->id());
        }
    }

    public function id(): ArtistId
    {
        return ArtistId::fromString($this->id);
    }

    public function name(): string
    {
        return $this->name;
    }

    public function slug(): Slug
    {
        return Slug::fromString($this->slug);
    }
}
