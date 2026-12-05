<?php

declare(strict_types=1);

namespace App\Tests\Unit\Catalog\Domain;

use App\Catalog\Domain\Brand\BrandId;
use App\Catalog\Domain\Editorial\EditorialStatus;
use App\Catalog\Domain\Editorial\TransitionNotAllowed;
use App\Catalog\Domain\Model\InstrumentType;
use App\Catalog\Domain\Model\Model;
use App\Catalog\Domain\Model\ModelHasAppearances;
use App\Catalog\Domain\Model\ModelId;
use App\Catalog\Domain\Model\ProductionPeriod;
use App\Catalog\Domain\Model\UnknownInstrumentType;
use App\Catalog\Domain\Slug\Slug;
use App\Tests\Unit\Catalog\Fixture\StubModelAppearances;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Model::class)]
#[CoversClass(ModelHasAppearances::class)]
#[CoversClass(InstrumentType::class)]
#[CoversClass(UnknownInstrumentType::class)]
final class ModelTest extends TestCase
{
    public function testAModelIsBornADraftWithItsDetails(): void
    {
        $brandId = BrandId::generate();
        $model = Model::create(
            ModelId::generate(),
            $brandId,
            '  Les   Paul ',
            Slug::fromString('gibson-les-paul'),
            InstrumentType::ElectricGuitar,
            ProductionPeriod::fromYears(1952, null, 2026),
            '<p>Goldtop</p>',
        );

        self::assertSame('Les Paul', $model->name());
        self::assertSame('gibson-les-paul', $model->slug()->toString());
        self::assertTrue($brandId->equals($model->brandId()));
        self::assertSame(InstrumentType::ElectricGuitar, $model->instrumentType());
        self::assertSame(1952, $model->productionPeriod()->startYear());
        self::assertTrue($model->productionPeriod()->isOngoing());
        self::assertSame('<p>Goldtop</p>', $model->article());
        self::assertSame(EditorialStatus::Draft, $model->editorialStatus());
        self::assertNull($model->firstPublishedAt());
    }

    public function testTheDetailsChangeButNotTheNameNorTheSlug(): void
    {
        $model = $this->lesPaul();
        $otherBrand = BrandId::generate();

        $model->changeDetails($otherBrand, InstrumentType::Bass, ProductionPeriod::fromYears(1958, 1960, 2026), '<p>Autre</p>');

        self::assertTrue($otherBrand->equals($model->brandId()));
        self::assertSame(InstrumentType::Bass, $model->instrumentType());
        self::assertSame(1960, $model->productionPeriod()->endYear());
        self::assertSame('<p>Autre</p>', $model->article());
        self::assertSame('Les Paul', $model->name());
        self::assertSame('gibson-les-paul', $model->slug()->toString());
    }

    public function testFirstPublishedAtIsKeptAcrossUnpublishing(): void
    {
        $model = $this->lesPaul();
        $first = new \DateTimeImmutable('2026-12-01 10:00:00');

        $model->publish($first);
        $model->unpublish();
        $model->publish(new \DateTimeImmutable('2026-12-05 10:00:00'));

        self::assertTrue($model->isPublished());
        self::assertEquals($first, $model->firstPublishedAt());
    }

    public function testPublishingTwiceIsRefused(): void
    {
        $model = $this->lesPaul();
        $model->publish(new \DateTimeImmutable());

        $this->expectException(TransitionNotAllowed::class);

        $model->publish(new \DateTimeImmutable());
    }

    public function testUnpublishingADraftIsRefused(): void
    {
        $this->expectException(TransitionNotAllowed::class);

        $this->lesPaul()->unpublish();
    }

    public function testAModelWithAppearancesCannotBeDeleted(): void
    {
        $model = $this->lesPaul();

        $this->expectException(ModelHasAppearances::class);

        $model->assertCanBeDeleted(new StubModelAppearances($model->id()));
    }

    public function testAModelWithoutAppearanceCanBeDeleted(): void
    {
        $this->expectNotToPerformAssertions();

        $this->lesPaul()->assertCanBeDeleted(new StubModelAppearances());
    }

    public function testAnUnknownTypeIsRefused(): void
    {
        self::assertSame(InstrumentType::Bass, InstrumentType::fromSlug('basse'));

        $this->expectException(UnknownInstrumentType::class);

        InstrumentType::fromSlug('ukulele');
    }

    private function lesPaul(): Model
    {
        return Model::create(
            ModelId::generate(),
            BrandId::generate(),
            'Les Paul',
            Slug::fromString('gibson-les-paul'),
            InstrumentType::ElectricGuitar,
            ProductionPeriod::fromYears(1952, null, 2026),
            '',
        );
    }
}
