<?php

declare(strict_types=1);

namespace App\Tests\Unit\Catalog\Domain;

use App\Catalog\Domain\Brand\Brand;
use App\Catalog\Domain\Brand\BrandHasModels;
use App\Catalog\Domain\Brand\BrandId;
use App\Catalog\Domain\Editorial\EditorialStatus;
use App\Catalog\Domain\Editorial\TransitionNotAllowed;
use App\Catalog\Domain\Slug\Slug;
use App\Tests\Unit\Catalog\Fixture\StubBrandModels;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Brand::class)]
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

    public function testTheNameIsNormalizedAtCreation(): void
    {
        $brand = Brand::create(BrandId::generate(), "  Music \t Man  ", Slug::fromString('music-man'), '');

        self::assertSame('Music Man', $brand->name());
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
