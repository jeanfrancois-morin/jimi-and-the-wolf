<?php

declare(strict_types=1);

namespace App\Tests\Unit\Catalog\Domain;

use App\Catalog\Domain\Brand\Brand;
use App\Catalog\Domain\Brand\BrandHasModels;
use App\Catalog\Domain\Brand\BrandId;
use App\Catalog\Domain\Brand\InvalidBrandName;
use App\Catalog\Domain\Editorial\EditorialStatus;
use App\Catalog\Domain\Editorial\TransitionNotAllowed;
use App\Catalog\Domain\Slug\Slug;
use App\Tests\Unit\Catalog\Fixture\StubBrandModels;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(Brand::class)]
#[CoversClass(InvalidBrandName::class)]
#[CoversClass(BrandHasModels::class)]
#[CoversClass(TransitionNotAllowed::class)]
final class BrandTest extends TestCase
{
    public function testABrandIsBornADraft(): void
    {
        $brand = $this->fender();

        self::assertSame(EditorialStatus::Draft, $brand->editorialStatus());
        self::assertFalse($brand->isPublished());
        self::assertNull($brand->firstPublishedAt());
        self::assertSame('Fender', $brand->name());
        self::assertSame('fender', $brand->slug()->toString());
    }

    public function testTheFirstPublicationIsRemembered(): void
    {
        $brand = $this->fender();
        $firstDay = new \DateTimeImmutable('2026-12-01 10:00:00 UTC');

        $brand->publish($firstDay);
        self::assertTrue($brand->isPublished());
        self::assertSame($firstDay, $brand->firstPublishedAt());

        $brand->unpublish();
        self::assertSame(EditorialStatus::Draft, $brand->editorialStatus());
        self::assertSame($firstDay, $brand->firstPublishedAt());

        $brand->publish(new \DateTimeImmutable('2026-12-05 10:00:00 UTC'));
        self::assertSame($firstDay, $brand->firstPublishedAt());
    }

    public function testAPublishedBrandCannotBePublishedAgain(): void
    {
        $brand = $this->fender();
        $brand->publish(new \DateTimeImmutable());

        $this->expectException(TransitionNotAllowed::class);

        $brand->publish(new \DateTimeImmutable());
    }

    public function testADraftCannotBeUnpublished(): void
    {
        $this->expectException(TransitionNotAllowed::class);

        $this->fender()->unpublish();
    }

    public function testThePresentationChanges(): void
    {
        $brand = $this->fender();

        $brand->changePresentation('<p>Fullerton</p>');

        self::assertSame('<p>Fullerton</p>', $brand->presentation());
    }

    public function testTheNameIsTrimmedAndItsSpacesReduced(): void
    {
        self::assertSame('Music Man', Brand::normalizeName("  Music \t \u{A0} Man  "));
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function invalidNames(): iterable
    {
        yield 'empty' => [''];
        yield 'spaces only' => ['   '];
        yield 'too long' => [str_repeat('a', Brand::NAME_MAX_LENGTH + 1)];
        yield 'no letter nor digit' => ['!!!'];
        yield 'control character' => ["Fen\u{0000}der"];
        yield 'zero-width character' => ["Fen\u{200B}der"];
        yield 'invalid UTF-8' => ["Fen\xC3der"];
    }

    #[DataProvider('invalidNames')]
    public function testRefusesAnInvalidName(string $name): void
    {
        $this->expectException(InvalidBrandName::class);

        Brand::normalizeName($name);
    }

    public function testANameOf150CharactersIsAccepted(): void
    {
        self::assertSame(str_repeat('é', 150), Brand::normalizeName(str_repeat('é', 150)));
    }

    public function testABrandWithModelsCannotBeDeleted(): void
    {
        $brand = $this->fender();

        $this->expectException(BrandHasModels::class);

        $brand->assertCanBeDeleted(new StubBrandModels($brand->id()));
    }

    public function testABrandWithoutModelsCanBeDeleted(): void
    {
        $this->expectNotToPerformAssertions();

        $this->fender()->assertCanBeDeleted(new StubBrandModels());
    }

    private function fender(): Brand
    {
        return Brand::create(BrandId::generate(), 'Fender', Slug::fromText('Fender'), '');
    }
}
