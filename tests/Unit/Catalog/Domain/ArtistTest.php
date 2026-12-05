<?php

declare(strict_types=1);

namespace App\Tests\Unit\Catalog\Domain;

use App\Catalog\Domain\Artist\Artist;
use App\Catalog\Domain\Artist\ArtistHasAppearances;
use App\Catalog\Domain\Artist\ArtistHasSongs;
use App\Catalog\Domain\Artist\ArtistId;
use App\Catalog\Domain\Naming\InvalidRecordName;
use App\Catalog\Domain\Slug\Slug;
use App\Tests\Unit\Catalog\Fixture\StubArtistAppearances;
use App\Tests\Unit\Catalog\Fixture\StubArtistSongs;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Artist::class)]
#[CoversClass(ArtistHasAppearances::class)]
#[CoversClass(ArtistHasSongs::class)]
final class ArtistTest extends TestCase
{
    public function testAnArtistHasANormalizedNameAndASlug(): void
    {
        $id = ArtistId::generate();
        $artist = Artist::create($id, '  Jimi   Hendrix ', Slug::fromString('jimi-hendrix'));

        self::assertTrue($id->equals($artist->id()));
        self::assertSame('Jimi Hendrix', $artist->name());
        self::assertSame('jimi-hendrix', $artist->slug()->toString());
    }

    public function testAnInvalidNameIsRefused(): void
    {
        $this->expectException(InvalidRecordName::class);

        Artist::create(ArtistId::generate(), '!!!', Slug::fromString('x'));
    }

    public function testAnArtistWithoutSongNorAppearanceCanBeDeleted(): void
    {
        $this->expectNotToPerformAssertions();

        $this->cream()->assertCanBeDeleted(new StubArtistAppearances(), new StubArtistSongs());
    }

    public function testAnArtistWhoPerformsSongsCannotBeDeleted(): void
    {
        $artist = $this->cream();

        $this->expectException(ArtistHasSongs::class);

        $artist->assertCanBeDeleted(new StubArtistAppearances(), new StubArtistSongs($artist->id()));
    }

    public function testAnArtistWhoPlaysInAppearancesCannotBeDeleted(): void
    {
        $artist = $this->cream();

        $this->expectException(ArtistHasAppearances::class);

        $artist->assertCanBeDeleted(new StubArtistAppearances($artist->id()), new StubArtistSongs());
    }

    private function cream(): Artist
    {
        return Artist::create(ArtistId::generate(), 'Cream', Slug::fromString('cream'));
    }
}
