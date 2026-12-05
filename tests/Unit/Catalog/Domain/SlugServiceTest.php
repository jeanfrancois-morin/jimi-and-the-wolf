<?php

declare(strict_types=1);

namespace App\Tests\Unit\Catalog\Domain;

use App\Catalog\Domain\Artist\ArtistId;
use App\Catalog\Domain\Brand\Brand;
use App\Catalog\Domain\Brand\BrandId;
use App\Catalog\Domain\Slug\Slug;
use App\Catalog\Domain\Slug\SlugScope;
use App\Catalog\Domain\Slug\SlugService;
use App\Catalog\Domain\Slug\UnsluggableText;
use App\Catalog\Domain\Song\Song;
use App\Catalog\Domain\Song\SongId;
use App\Tests\Unit\Catalog\Fixture\InMemoryBrandRepository;
use App\Tests\Unit\Catalog\Fixture\InMemorySongRepository;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(SlugService::class)]
final class SlugServiceTest extends TestCase
{
    public function testAFreeSlugIsKept(): void
    {
        $service = new SlugService(new InMemoryBrandRepository());

        self::assertSame('fender', $service->uniqueSlug(SlugScope::Brand, 'Fender')->toString());
    }

    public function testCollisionsTakeTheNextFreeNumericSuffix(): void
    {
        $brands = new InMemoryBrandRepository();
        foreach (['fender', 'fender-2'] as $slug) {
            $brands->add(Brand::create(BrandId::generate(), 'Fender', Slug::fromString($slug), ''));
        }

        $service = new SlugService($brands);

        self::assertSame('fender-3', $service->uniqueSlug(SlugScope::Brand, 'Fender')->toString());
    }

    public function testASongKeepsItsTitleWhenItIsFree(): void
    {
        $service = new SlugService(new InMemorySongRepository());

        self::assertSame('crossroads', $service->uniqueSongSlug('Crossroads', 'Cream')->toString());
    }

    public function testATakenSongTitleAddsThePerformerThenANumericSuffix(): void
    {
        $songs = new InMemorySongRepository();
        $service = new SlugService($songs);

        $this->addSong($songs, 'crossroads');
        self::assertSame('crossroads-cream', $service->uniqueSongSlug('Crossroads', 'Cream')->toString());

        $this->addSong($songs, 'crossroads-cream');
        self::assertSame('crossroads-cream-2', $service->uniqueSongSlug('Crossroads', 'Cream')->toString());

        $this->addSong($songs, 'crossroads-cream-2');
        self::assertSame('crossroads-cream-3', $service->uniqueSongSlug('Crossroads', 'Cream')->toString());
    }

    public function testASongTitleWithoutLetterNorDigitGivesNoSlug(): void
    {
        $this->expectException(UnsluggableText::class);

        (new SlugService(new InMemorySongRepository()))->uniqueSongSlug('!!!', 'Cream');
    }

    private function addSong(InMemorySongRepository $songs, string $slug): void
    {
        $songs->add(Song::create(SongId::generate(), 'Crossroads', Slug::fromString($slug), ArtistId::generate(), null, null));
    }
}
