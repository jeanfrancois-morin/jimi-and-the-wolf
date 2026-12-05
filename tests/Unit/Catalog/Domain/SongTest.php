<?php

declare(strict_types=1);

namespace App\Tests\Unit\Catalog\Domain;

use App\Catalog\Domain\Artist\ArtistId;
use App\Catalog\Domain\Naming\InvalidRecordName;
use App\Catalog\Domain\Slug\Slug;
use App\Catalog\Domain\Song\InvalidSongAlbum;
use App\Catalog\Domain\Song\Song;
use App\Catalog\Domain\Song\SongHasAppearances;
use App\Catalog\Domain\Song\SongId;
use App\Catalog\Domain\Song\SongYear;
use App\Tests\Unit\Catalog\Fixture\StubSongAppearances;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(Song::class)]
#[CoversClass(SongHasAppearances::class)]
#[CoversClass(InvalidSongAlbum::class)]
final class SongTest extends TestCase
{
    public function testASongHasItsDetails(): void
    {
        $performer = ArtistId::generate();
        $song = Song::create(
            SongId::generate(),
            '  Crossroads ',
            Slug::fromString('crossroads'),
            $performer,
            SongYear::fromInt(1968, 2026),
            ' Wheels  of Fire ',
        );

        self::assertSame('Crossroads', $song->title());
        self::assertSame('crossroads', $song->slug()->toString());
        self::assertTrue($performer->equals($song->performerId()));
        self::assertSame(1968, $song->year());
        self::assertSame('Wheels of Fire', $song->album());
    }

    public function testTheYearAndTheAlbumAreOptional(): void
    {
        $song = Song::create(SongId::generate(), 'Crossroads', Slug::fromString('crossroads'), ArtistId::generate(), null, "  \u{00A0} ");

        self::assertNull($song->year());
        self::assertNull($song->album());
    }

    public function testAnInvalidTitleIsRefused(): void
    {
        $this->expectException(InvalidRecordName::class);

        Song::create(SongId::generate(), '', Slug::fromString('x'), ArtistId::generate(), null, null);
    }

    /**
     * @return iterable<string, array{string, int}>
     */
    public static function invalidAlbums(): iterable
    {
        yield 'too long' => [str_repeat('a', 151), InvalidRecordName::TOO_LONG];
        yield 'invisible character' => ["Wheels\u{200B}", InvalidRecordName::FORBIDDEN_CHARACTER];
        yield 'no letter nor digit' => ['!!!', InvalidRecordName::NO_LETTER_OR_DIGIT];
    }

    #[DataProvider('invalidAlbums')]
    public function testAnInvalidAlbumIsRefusedWithItsCause(string $album, int $cause): void
    {
        try {
            Song::normalizeAlbum($album);
            self::fail('The album was accepted.');
        } catch (InvalidSongAlbum $exception) {
            self::assertSame($cause, $exception->getCode());
        }
    }

    public function testTheDetailsChangeButNotTheTitleNorTheSlug(): void
    {
        $song = $this->crossroads();
        $otherPerformer = ArtistId::generate();

        $song->changeDetails($otherPerformer, SongYear::fromInt(1936, 2026), 'King of the Delta Blues Singers');

        self::assertTrue($otherPerformer->equals($song->performerId()));
        self::assertSame(1936, $song->year());
        self::assertSame('King of the Delta Blues Singers', $song->album());
        self::assertSame('Crossroads', $song->title());
        self::assertSame('crossroads', $song->slug()->toString());
    }

    public function testARefusedChangeChangesNothing(): void
    {
        $song = $this->crossroads();
        $performer = $song->performerId();

        try {
            $song->changeDetails(ArtistId::generate(), null, '!!!');
            self::fail('The change was accepted.');
        } catch (InvalidSongAlbum) {
            self::assertTrue($performer->equals($song->performerId()));
            self::assertSame(1968, $song->year());
            self::assertSame('Wheels of Fire', $song->album());
        }
    }

    public function testASongWithAppearancesCannotBeDeleted(): void
    {
        $song = $this->crossroads();

        $this->expectException(SongHasAppearances::class);

        $song->assertCanBeDeleted(new StubSongAppearances($song->id()));
    }

    public function testASongWithoutAppearanceCanBeDeleted(): void
    {
        $this->expectNotToPerformAssertions();

        $this->crossroads()->assertCanBeDeleted(new StubSongAppearances());
    }

    private function crossroads(): Song
    {
        return Song::create(SongId::generate(), 'Crossroads', Slug::fromString('crossroads'), ArtistId::generate(), SongYear::fromInt(1968, 2026), 'Wheels of Fire');
    }
}
