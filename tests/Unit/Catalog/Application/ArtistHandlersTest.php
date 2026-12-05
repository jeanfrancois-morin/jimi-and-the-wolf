<?php

declare(strict_types=1);

namespace App\Tests\Unit\Catalog\Application;

use App\Catalog\Application\Artist\CreateArtist;
use App\Catalog\Application\Artist\CreateArtistHandler;
use App\Catalog\Application\Artist\DeleteArtist;
use App\Catalog\Application\Artist\DeleteArtistHandler;
use App\Catalog\Domain\Artist\ArtistHasAppearances;
use App\Catalog\Domain\Artist\ArtistHasSongs;
use App\Catalog\Domain\Artist\ArtistId;
use App\Catalog\Domain\Artist\ArtistNotFound;
use App\Catalog\Domain\Naming\InvalidRecordName;
use App\Catalog\Domain\Slug\SlugService;
use App\Tests\Unit\Catalog\Fixture\InMemoryArtistRepository;
use App\Tests\Unit\Catalog\Fixture\StubArtistAppearances;
use App\Tests\Unit\Catalog\Fixture\StubArtistSongs;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;

#[CoversClass(CreateArtistHandler::class)]
#[CoversClass(DeleteArtistHandler::class)]
#[CoversClass(ArtistNotFound::class)]
final class ArtistHandlersTest extends TestCase
{
    private InMemoryArtistRepository $artists;

    protected function setUp(): void
    {
        $this->artists = new InMemoryArtistRepository();
    }

    public function testCreatesAnArtistWithASlug(): void
    {
        $id = $this->create('  Cream ');

        $artist = $this->artists->get($id);
        self::assertSame('Cream', $artist->name());
        self::assertSame('cream', $artist->slug()->toString());
    }

    public function testANamesakeGetsANumericSuffix(): void
    {
        $this->create('Cream');
        $id = $this->create('CREAM');

        self::assertSame('cream-2', $this->artists->get($id)->slug()->toString());
    }

    #[TestWith([''])]
    #[TestWith(['!!!'])]
    #[TestWith(["Cr\u{200B}eam"])]
    #[TestWith(['ー'])]
    public function testAnInvalidNameCreatesNothing(string $name): void
    {
        try {
            $this->create($name);
            self::fail('The artist was created.');
        } catch (InvalidRecordName) {
            self::assertSame([], $this->artists->all());
        }
    }

    public function testATooLongNameCreatesNothing(): void
    {
        try {
            $this->create(str_repeat('a', 151));
            self::fail('The artist was created.');
        } catch (InvalidRecordName $exception) {
            self::assertSame(InvalidRecordName::TOO_LONG, $exception->getCode());
            self::assertSame([], $this->artists->all());
        }
    }

    public function testDeletesAnArtistWithoutSongNorAppearance(): void
    {
        $id = $this->create('Cream');

        (new DeleteArtistHandler($this->artists, new StubArtistAppearances(), new StubArtistSongs()))(new DeleteArtist($id->toString()));

        self::assertSame([], $this->artists->all());
    }

    public function testRefusesToDeleteAnArtistWhoPerformsSongs(): void
    {
        $id = $this->create('Cream');

        try {
            (new DeleteArtistHandler($this->artists, new StubArtistAppearances(), new StubArtistSongs($id)))(new DeleteArtist($id->toString()));
            self::fail('The artist was deleted.');
        } catch (ArtistHasSongs) {
            self::assertCount(1, $this->artists->all());
        }
    }

    public function testRefusesToDeleteAnArtistWhoPlaysInAppearances(): void
    {
        $id = $this->create('Cream');

        try {
            (new DeleteArtistHandler($this->artists, new StubArtistAppearances($id), new StubArtistSongs()))(new DeleteArtist($id->toString()));
            self::fail('The artist was deleted.');
        } catch (ArtistHasAppearances) {
            self::assertCount(1, $this->artists->all());
        }
    }

    public function testAnUnknownArtistIsNotFound(): void
    {
        $this->expectException(ArtistNotFound::class);

        (new DeleteArtistHandler($this->artists, new StubArtistAppearances(), new StubArtistSongs()))(new DeleteArtist(ArtistId::generate()->toString()));
    }

    private function create(string $name): ArtistId
    {
        $id = ArtistId::generate();
        (new CreateArtistHandler($this->artists, new SlugService($this->artists)))(new CreateArtist($id->toString(), $name));

        return $id;
    }
}
