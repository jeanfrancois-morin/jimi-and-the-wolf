<?php

declare(strict_types=1);

namespace App\Tests\Unit\Catalog\Application;

use App\Catalog\Application\Model\CreateModel;
use App\Catalog\Application\Model\CreateModelHandler;
use App\Catalog\Application\Model\DeleteModel;
use App\Catalog\Application\Model\DeleteModelHandler;
use App\Catalog\Application\Model\ModelBrands;
use App\Catalog\Application\Model\PublishModel;
use App\Catalog\Application\Model\PublishModelHandler;
use App\Catalog\Application\Model\UnpublishModel;
use App\Catalog\Application\Model\UnpublishModelHandler;
use App\Catalog\Application\Model\UpdateModel;
use App\Catalog\Application\Model\UpdateModelHandler;
use App\Catalog\Domain\Brand\Brand;
use App\Catalog\Domain\Brand\BrandId;
use App\Catalog\Domain\Editorial\EditorialStatus;
use App\Catalog\Domain\Model\InstrumentType;
use App\Catalog\Domain\Model\InvalidProductionPeriod;
use App\Catalog\Domain\Model\ModelHasAppearances;
use App\Catalog\Domain\Model\ModelId;
use App\Catalog\Domain\Model\ModelNotFound;
use App\Catalog\Domain\Model\UnknownInstrumentType;
use App\Catalog\Domain\Model\UnknownModelBrand;
use App\Catalog\Domain\Naming\InvalidRecordName;
use App\Catalog\Domain\Slug\Slug;
use App\Catalog\Domain\Slug\SlugService;
use App\Shared\Application\Validation\InvalidInput;
use App\Tests\Unit\Catalog\Fixture\DomainEditorialWorkflow;
use App\Tests\Unit\Catalog\Fixture\InMemoryBrandRepository;
use App\Tests\Unit\Catalog\Fixture\InMemoryModelRepository;
use App\Tests\Unit\Catalog\Fixture\PassThroughRichTextSanitizer;
use App\Tests\Unit\Catalog\Fixture\StubModelAppearances;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Clock\MockClock;

#[CoversClass(CreateModelHandler::class)]
#[CoversClass(UpdateModelHandler::class)]
#[CoversClass(PublishModelHandler::class)]
#[CoversClass(UnpublishModelHandler::class)]
#[CoversClass(DeleteModelHandler::class)]
#[CoversClass(ModelBrands::class)]
#[CoversClass(ModelNotFound::class)]
#[CoversClass(UnknownModelBrand::class)]
final class ModelHandlersTest extends TestCase
{
    private InMemoryBrandRepository $brands;
    private InMemoryModelRepository $models;
    private MockClock $clock;
    private BrandId $gibson;

    protected function setUp(): void
    {
        $this->brands = new InMemoryBrandRepository();
        $this->models = new InMemoryModelRepository();
        $this->clock = new MockClock('2026-12-01 10:00:00', 'UTC');

        $this->gibson = BrandId::generate();
        $this->brands->add(Brand::create($this->gibson, 'Gibson', Slug::fromString('gibson'), ''));
    }

    public function testCreatesADraftWhoseSlugIsTheBrandAndTheName(): void
    {
        $id = $this->create('  Les Paul ', article: '<p>Goldtop</p>');

        $model = $this->models->get($id);
        self::assertSame('Les Paul', $model->name());
        self::assertSame('gibson-les-paul', $model->slug()->toString());
        self::assertTrue($this->gibson->equals($model->brandId()));
        self::assertSame(InstrumentType::ElectricGuitar, $model->instrumentType());
        self::assertSame(1952, $model->productionPeriod()->startYear());
        self::assertSame('[sanitized]<p>Goldtop</p>', $model->article());
        self::assertSame(EditorialStatus::Draft, $model->editorialStatus());
    }

    public function testASecondModelOfTheSameBrandAndNameGetsANumericSuffix(): void
    {
        $this->create('Les Paul');
        $id = $this->create('LES PAUL');

        self::assertSame('gibson-les-paul-2', $this->models->get($id)->slug()->toString());
    }

    public function testAnInvalidNameCreatesNothing(): void
    {
        $this->assertCreatesNothing(InvalidRecordName::class, fn () => $this->create('!!!'));
    }

    public function testANameWhoseLettersGiveNoSlugCreatesNothing(): void
    {
        // "ー" is a letter (\p{Lm}) without ASCII transliteration: the slug would be the brand's alone.
        try {
            $this->create('ー');
            self::fail('The name was accepted.');
        } catch (InvalidRecordName $exception) {
            self::assertSame(InvalidRecordName::NO_LETTER_OR_DIGIT, $exception->getCode());
            self::assertSame([], $this->models->all());
        }
    }

    public function testAnUnknownBrandCreatesNothing(): void
    {
        $this->assertCreatesNothing(UnknownModelBrand::class, fn () => $this->create('Les Paul', brandId: BrandId::generate()->toString()));
        $this->assertCreatesNothing(UnknownModelBrand::class, fn () => $this->create('Les Paul', brandId: ''));
    }

    public function testAnUnknownTypeCreatesNothing(): void
    {
        $this->assertCreatesNothing(UnknownInstrumentType::class, fn () => $this->create('Les Paul', type: ''));
    }

    public function testAnInvalidPeriodCreatesNothing(): void
    {
        $this->assertCreatesNothing(InvalidProductionPeriod::class, fn () => $this->create('Les Paul', start: null));
        $this->assertCreatesNothing(InvalidProductionPeriod::class, fn () => $this->create('Les Paul', start: 2027));
        $this->assertCreatesNothing(InvalidProductionPeriod::class, fn () => $this->create('Les Paul', start: 1960, end: 1958));
    }

    public function testUpdatesEverythingButTheName(): void
    {
        $id = $this->create('Les Paul');
        $epiphone = BrandId::generate();
        $this->brands->add(Brand::create($epiphone, 'Epiphone', Slug::fromString('epiphone'), ''));

        $this->update(new UpdateModel($id->toString(), $epiphone->toString(), 'basse', 1958, 1960, '<p>Autre</p>'));

        $model = $this->models->get($id);
        self::assertTrue($epiphone->equals($model->brandId()));
        self::assertSame(InstrumentType::Bass, $model->instrumentType());
        self::assertSame(1960, $model->productionPeriod()->endYear());
        self::assertSame('[sanitized]<p>Autre</p>', $model->article());
        self::assertSame('Les Paul', $model->name());
        self::assertSame('gibson-les-paul', $model->slug()->toString());
    }

    public function testARefusedUpdateChangesNothing(): void
    {
        $id = $this->create('Les Paul');

        try {
            $this->update(new UpdateModel($id->toString(), $this->gibson->toString(), 'basse', 1960, 1958));
            self::fail('The update was accepted.');
        } catch (InvalidProductionPeriod) {
            $model = $this->models->get($id);
            self::assertSame(InstrumentType::ElectricGuitar, $model->instrumentType());
            self::assertTrue($model->productionPeriod()->isOngoing());
        }
    }

    public function testPublishesThenUnpublishesKeepingTheFirstPublicationDate(): void
    {
        $id = $this->create('Les Paul');
        $workflow = new DomainEditorialWorkflow($this->clock);
        $publish = new PublishModelHandler($this->models, $workflow);

        $publish(new PublishModel($id->toString()));
        $firstPublishedAt = $this->models->get($id)->firstPublishedAt();
        self::assertEquals($this->clock->now(), $firstPublishedAt);

        (new UnpublishModelHandler($this->models, $workflow))(new UnpublishModel($id->toString()));
        self::assertSame(EditorialStatus::Draft, $this->models->get($id)->editorialStatus());

        $this->clock->modify('+3 days');
        $publish(new PublishModel($id->toString()));
        self::assertSame($firstPublishedAt, $this->models->get($id)->firstPublishedAt());
    }

    public function testDeletesAModelWithoutAppearance(): void
    {
        $id = $this->create('Les Paul');

        (new DeleteModelHandler($this->models, new StubModelAppearances()))(new DeleteModel($id->toString()));

        self::assertSame([], $this->models->all());
    }

    public function testRefusesToDeleteAModelWithAppearances(): void
    {
        $id = $this->create('Les Paul');

        try {
            (new DeleteModelHandler($this->models, new StubModelAppearances($id)))(new DeleteModel($id->toString()));
            self::fail('The model was deleted.');
        } catch (ModelHasAppearances) {
            self::assertCount(1, $this->models->all());
        }
    }

    public function testAnUnknownModelIsNotFound(): void
    {
        $this->expectException(ModelNotFound::class);

        (new PublishModelHandler($this->models, new DomainEditorialWorkflow($this->clock)))(new PublishModel(ModelId::generate()->toString()));
    }

    public function testEveryRefusedValueIsReportedAtOnce(): void
    {
        $this->assertCreatesNothing(InvalidInput::class, fn (): ModelId => $this->create('!!!', BrandId::generate()->toString(), 'theremine', 1849));

        try {
            $this->create('!!!', BrandId::generate()->toString(), 'theremine', 1849);
        } catch (InvalidInput $exception) {
            self::assertSame(
                [InvalidRecordName::class, UnknownModelBrand::class, UnknownInstrumentType::class, InvalidProductionPeriod::class],
                array_map(static fn (\Throwable $reason): string => $reason::class, $exception->reasons()),
            );
        }
    }

    private function create(
        string $name,
        ?string $brandId = null,
        string $type = 'guitare-electrique',
        ?int $start = 1952,
        ?int $end = null,
        string $article = '',
    ): ModelId {
        $id = ModelId::generate();

        $handler = new CreateModelHandler(
            $this->models,
            new ModelBrands($this->brands),
            new SlugService($this->models),
            new PassThroughRichTextSanitizer(),
            $this->clock,
        );
        $handler(new CreateModel($id->toString(), $brandId ?? $this->gibson->toString(), $name, $type, $start, $end, $article));

        return $id;
    }

    private function update(UpdateModel $command): void
    {
        (new UpdateModelHandler($this->models, new ModelBrands($this->brands), new PassThroughRichTextSanitizer(), $this->clock))($command);
    }

    /**
     * @param class-string<\Throwable> $expected
     * @param \Closure(): mixed        $create
     */
    private function assertCreatesNothing(string $expected, \Closure $create): void
    {
        try {
            $create();
            self::fail('The model was created.');
        } catch (\Throwable $exception) {
            self::assertInstanceOf($expected, $exception);
            self::assertSame([], $this->models->all());
        }
    }
}
