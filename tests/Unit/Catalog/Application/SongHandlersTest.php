<?php

declare(strict_types=1);

namespace App\Tests\Unit\Catalog\Application;

use App\Catalog\Application\Song\CreateSong;
use App\Catalog\Application\Song\CreateSongHandler;
use App\Catalog\Application\Song\DeleteSong;
use App\Catalog\Application\Song\DeleteSongHandler;
use App\Catalog\Application\Song\SongPerformers;
use App\Catalog\Application\Song\UpdateSong;
use App\Catalog\Application\Song\UpdateSongHandler;
use App\Catalog\Domain\Artist\Artist;
use App\Catalog\Domain\Artist\ArtistId;
use App\Catalog\Domain\Naming\InvalidRecordName;
use App\Catalog\Domain\Slug\Slug;
use App\Catalog\Domain\Slug\SlugService;
use App\Catalog\Domain\Song\InvalidSongAlbum;
use App\Catalog\Domain\Song\InvalidSongYear;
use App\Catalog\Domain\Song\SongHasAppearances;
use App\Catalog\Domain\Song\SongId;
use App\Catalog\Domain\Song\SongNotFound;
use App\Catalog\Domain\Song\UnknownSongPerformer;
use App\Shared\Application\Validation\InputChecks;
use App\Shared\Application\Validation\InvalidInput;
use App\Tests\Unit\Catalog\Fixture\InMemoryArtistRepository;
use App\Tests\Unit\Catalog\Fixture\InMemorySongRepository;
use App\Tests\Unit\Catalog\Fixture\StubSongAppearances;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Clock\MockClock;

#[CoversClass(CreateSongHandler::class)]
#[CoversClass(UpdateSongHandler::class)]
#[CoversClass(DeleteSongHandler::class)]
#[CoversClass(SongPerformers::class)]
#[CoversClass(SongNotFound::class)]
#[CoversClass(UnknownSongPerformer::class)]
#[CoversClass(InputChecks::class)]
final class SongHandlersTest extends TestCase
{
    private InMemoryArtistRepository $artists;
    private InMemorySongRepository $songs;
    private MockClock $clock;
    private ArtistId $cream;

    protected function setUp(): void
    {
        $this->artists = new InMemoryArtistRepository();
        $this->songs = new InMemorySongRepository();
        $this->clock = new MockClock('2026-12-05 10:00:00', 'UTC');

        $this->cream = $this->addArtist('Cream', 'cream');
    }

    public function testCreatesASongWhoseSlugIsItsTitle(): void
    {
        $id = $this->create(' Crossroads ', year: 1968, album: 'Wheels of Fire');

        $song = $this->songs->get($id);
        self::assertSame('Crossroads', $song->title());
        self::assertSame('crossroads', $song->slug()->toString());
        self::assertTrue($this->cream->equals($song->performerId()));
        self::assertSame(1968, $song->year());
        self::assertSame('Wheels of Fire', $song->album());
    }

    public function testATakenTitleAddsThePerformerThenANumericSuffix(): void
    {
        $robertJohnson = $this->addArtist('Robert Johnson', 'robert-johnson');

        $this->create('Crossroads', $robertJohnson->toString());
        $second = $this->create('Crossroads');
        $third = $this->create('crossroads');

        self::assertSame('crossroads-cream', $this->songs->get($second)->slug()->toString());
        self::assertSame('crossroads-cream-2', $this->songs->get($third)->slug()->toString());
    }

    public function testTheYearAndTheAlbumAreOptional(): void
    {
        $id = $this->create('Crossroads', album: '  ');

        $song = $this->songs->get($id);
        self::assertNull($song->year());
        self::assertNull($song->album());
    }

    public function testAYearOutOfRangeCreatesNothing(): void
    {
        $this->assertCreatesNothing(InvalidSongYear::class, fn () => $this->create('Crossroads', year: 1849));
        $this->assertCreatesNothing(InvalidSongYear::class, fn () => $this->create('Crossroads', year: 2027));
    }

    public function testTheCurrentYearComesFromTheClock(): void
    {
        $this->clock->modify('2027-01-01 00:00:00');

        $id = $this->create('Crossroads', year: 2027);

        self::assertSame(2027, $this->songs->get($id)->year());
    }

    public function testAnUnknownPerformerCreatesNothing(): void
    {
        $this->assertCreatesNothing(UnknownSongPerformer::class, fn () => $this->create('Crossroads', ArtistId::generate()->toString()));
        $this->assertCreatesNothing(UnknownSongPerformer::class, fn () => $this->create('Crossroads', ''));
    }

    public function testAnInvalidTitleCreatesNothing(): void
    {
        $this->assertCreatesNothing(InvalidRecordName::class, fn () => $this->create(''));
        $this->assertCreatesNothing(InvalidRecordName::class, fn () => $this->create('!!!'));
        $this->assertCreatesNothing(InvalidRecordName::class, fn () => $this->create(str_repeat('a', 151)));
        $this->assertCreatesNothing(InvalidRecordName::class, fn () => $this->create("Cross\u{200B}roads"));
        // A letter without ASCII transliteration gives no slug.
        $this->assertCreatesNothing(InvalidRecordName::class, fn () => $this->create('ー'));
    }

    public function testAnInvalidAlbumCreatesNothing(): void
    {
        $this->assertCreatesNothing(InvalidSongAlbum::class, fn () => $this->create('Crossroads', album: '!!!'));
    }

    public function testUpdatesEverythingButTheTitle(): void
    {
        $id = $this->create('Crossroads', year: 1968, album: 'Wheels of Fire');
        $robertJohnson = $this->addArtist('Robert Johnson', 'robert-johnson');

        $this->update(new UpdateSong($id->toString(), $robertJohnson->toString(), 1936, 'King of the Delta Blues Singers'));

        $song = $this->songs->get($id);
        self::assertTrue($robertJohnson->equals($song->performerId()));
        self::assertSame(1936, $song->year());
        self::assertSame('King of the Delta Blues Singers', $song->album());
        self::assertSame('Crossroads', $song->title());
        self::assertSame('crossroads', $song->slug()->toString());
    }

    public function testAnUpdateMayEmptyTheYearAndTheAlbum(): void
    {
        $id = $this->create('Crossroads', year: 1968, album: 'Wheels of Fire');

        $this->update(new UpdateSong($id->toString(), $this->cream->toString()));

        self::assertNull($this->songs->get($id)->year());
        self::assertNull($this->songs->get($id)->album());
    }

    public function testARefusedUpdateChangesNothing(): void
    {
        $id = $this->create('Crossroads', year: 1968);

        foreach ([
            new UpdateSong($id->toString(), ArtistId::generate()->toString(), 1970),
            new UpdateSong($id->toString(), $this->cream->toString(), 1849),
            new UpdateSong($id->toString(), $this->cream->toString(), 1970, '!!!'),
        ] as $command) {
            try {
                $this->update($command);
                self::fail('The update was accepted.');
            } catch (UnknownSongPerformer|InvalidSongYear|InvalidSongAlbum) {
                $song = $this->songs->get($id);
                self::assertTrue($this->cream->equals($song->performerId()));
                self::assertSame(1968, $song->year());
            }
        }
    }

    public function testDeletesASongWithoutAppearance(): void
    {
        $id = $this->create('Crossroads');

        (new DeleteSongHandler($this->songs, new StubSongAppearances()))(new DeleteSong($id->toString()));

        self::assertSame([], $this->songs->all());
    }

    public function testRefusesToDeleteASongWithAppearances(): void
    {
        $id = $this->create('Crossroads');

        try {
            (new DeleteSongHandler($this->songs, new StubSongAppearances($id)))(new DeleteSong($id->toString()));
            self::fail('The song was deleted.');
        } catch (SongHasAppearances) {
            self::assertCount(1, $this->songs->all());
        }
    }

    public function testAnUnknownSongIsNotFound(): void
    {
        $this->expectException(SongNotFound::class);

        $this->update(new UpdateSong(SongId::generate()->toString(), $this->cream->toString()));
    }

    private function addArtist(string $name, string $slug): ArtistId
    {
        $id = ArtistId::generate();
        $this->artists->add(Artist::create($id, $name, Slug::fromString($slug)));

        return $id;
    }

    public function testEveryRefusedValueIsReportedAtOnce(): void
    {
        try {
            $this->create('!!!', ArtistId::generate()->toString(), 1849, "Wheels\u{200B} of Fire");
            self::fail('The song was created.');
        } catch (InvalidInput $exception) {
            self::assertSame(
                [InvalidRecordName::class, UnknownSongPerformer::class, InvalidSongYear::class, InvalidSongAlbum::class],
                array_map(static fn (\Throwable $reason): string => $reason::class, $exception->reasons()),
            );
        }

        self::assertSame([], $this->songs->all());
    }

    public function testEveryRefusedChangeIsReportedAtOnce(): void
    {
        $id = $this->create('Crossroads', year: 1968, album: 'Wheels of Fire');

        try {
            $this->update(new UpdateSong($id->toString(), $this->cream->toString(), 1849, "Wheels\u{200B} of Fire"));
            self::fail('The song was changed.');
        } catch (InvalidInput $exception) {
            self::assertSame(
                [InvalidSongYear::class, InvalidSongAlbum::class],
                array_map(static fn (\Throwable $reason): string => $reason::class, $exception->reasons()),
            );
        }

        self::assertSame(1968, $this->songs->get($id)->year());
        self::assertSame('Wheels of Fire', $this->songs->get($id)->album());
    }

    private function create(string $title, ?string $performerId = null, ?int $year = null, ?string $album = null): SongId
    {
        $id = SongId::generate();

        $handler = new CreateSongHandler($this->songs, new SongPerformers($this->artists), new SlugService($this->songs), $this->clock);
        $handler(new CreateSong($id->toString(), $title, $performerId ?? $this->cream->toString(), $year, $album));

        return $id;
    }

    private function update(UpdateSong $command): void
    {
        (new UpdateSongHandler($this->songs, new SongPerformers($this->artists), $this->clock))($command);
    }

    /**
     * @param class-string<\Throwable> $expected
     * @param \Closure(): mixed        $create
     */
    private function assertCreatesNothing(string $expected, \Closure $create): void
    {
        try {
            $create();
            self::fail('The song was created.');
        } catch (\Throwable $exception) {
            self::assertInstanceOf($expected, $exception);
            self::assertSame([], $this->songs->all());
        }
    }
}
