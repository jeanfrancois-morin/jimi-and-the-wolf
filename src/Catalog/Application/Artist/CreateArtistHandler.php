<?php

declare(strict_types=1);

namespace App\Catalog\Application\Artist;

use App\Catalog\Domain\Artist\Artist;
use App\Catalog\Domain\Artist\ArtistId;
use App\Catalog\Domain\Artist\ArtistRepository;
use App\Catalog\Domain\Naming\InvalidRecordName;
use App\Catalog\Domain\Naming\RecordName;
use App\Catalog\Domain\Slug\SlugScope;
use App\Catalog\Domain\Slug\SlugService;
use App\Catalog\Domain\Slug\UnsluggableText;

/**
 * Creates an artist with a unique slug built from its name (AD-10): a second "Cream" gets "cream-2".
 */
final readonly class CreateArtistHandler
{
    public function __construct(
        private ArtistRepository $artists,
        private SlugService $slugs,
    ) {
    }

    /**
     * @throws InvalidRecordName
     */
    public function __invoke(CreateArtist $command): void
    {
        $name = RecordName::normalize($command->name);

        try {
            $slug = $this->slugs->uniqueSlug(SlugScope::Artist, $name);
        } catch (UnsluggableText) {
            throw InvalidRecordName::noLetterOrDigit();
        }

        $this->artists->add(Artist::create(ArtistId::fromString($command->artistId), $name, $slug));
    }
}
