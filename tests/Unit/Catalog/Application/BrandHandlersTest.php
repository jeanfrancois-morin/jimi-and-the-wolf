<?php

declare(strict_types=1);

namespace App\Tests\Unit\Catalog\Application;

use App\Catalog\Application\Brand\CreateBrand;
use App\Catalog\Application\Brand\CreateBrandHandler;
use App\Catalog\Application\Brand\DeleteBrand;
use App\Catalog\Application\Brand\DeleteBrandHandler;
use App\Catalog\Application\Brand\PublishBrand;
use App\Catalog\Application\Brand\PublishBrandHandler;
use App\Catalog\Application\Brand\UnpublishBrand;
use App\Catalog\Application\Brand\UnpublishBrandHandler;
use App\Catalog\Application\Brand\UpdateBrand;
use App\Catalog\Application\Brand\UpdateBrandHandler;
use App\Catalog\Domain\Brand\BrandHasModels;
use App\Catalog\Domain\Brand\BrandId;
use App\Catalog\Domain\Brand\BrandNotFound;
use App\Catalog\Domain\Editorial\EditorialStatus;
use App\Catalog\Domain\Naming\InvalidRecordName;
use App\Catalog\Domain\Slug\SlugService;
use App\Tests\Unit\Catalog\Fixture\DomainEditorialWorkflow;
use App\Tests\Unit\Catalog\Fixture\InMemoryBrandRepository;
use App\Tests\Unit\Catalog\Fixture\PassThroughRichTextSanitizer;
use App\Tests\Unit\Catalog\Fixture\StubBrandModels;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Clock\MockClock;

#[CoversClass(CreateBrandHandler::class)]
#[CoversClass(UpdateBrandHandler::class)]
#[CoversClass(PublishBrandHandler::class)]
#[CoversClass(UnpublishBrandHandler::class)]
#[CoversClass(DeleteBrandHandler::class)]
#[CoversClass(BrandNotFound::class)]
final class BrandHandlersTest extends TestCase
{
    private InMemoryBrandRepository $brands;
    private MockClock $clock;

    protected function setUp(): void
    {
        $this->brands = new InMemoryBrandRepository();
        $this->clock = new MockClock('2026-12-01 10:00:00', 'UTC');
    }

    public function testCreatesADraftWithASanitizedPresentation(): void
    {
        $id = $this->create('  Fender ', '<p>Fullerton</p>');

        $brand = $this->brands->get($id);
        self::assertSame('Fender', $brand->name());
        self::assertSame('fender', $brand->slug()->toString());
        self::assertSame('[sanitized]<p>Fullerton</p>', $brand->presentation());
        self::assertSame(EditorialStatus::Draft, $brand->editorialStatus());
    }

    public function testASecondBrandOfTheSameNameGetsANumericSuffix(): void
    {
        $this->create('Fender');
        $id = $this->create('FENDER');

        self::assertSame('fender-2', $this->brands->get($id)->slug()->toString());
    }

    public function testANameWithoutLetterNorDigitCreatesNothing(): void
    {
        try {
            $this->create('!!!');
            self::fail('The name was accepted.');
        } catch (InvalidRecordName) {
            self::assertSame([], $this->brands->all());
        }
    }

    public function testANameWhoseLettersGiveNoSlugCreatesNothing(): void
    {
        // "ー" is a letter (\p{Lm}), but it has no ASCII transliteration.
        try {
            $this->create('ー');
            self::fail('The name was accepted.');
        } catch (InvalidRecordName $exception) {
            self::assertSame(InvalidRecordName::NO_LETTER_OR_DIGIT, $exception->getCode());
            self::assertSame([], $this->brands->all());
        }
    }

    public function testUpdatesThePresentationOnly(): void
    {
        $id = $this->create('Fender');

        (new UpdateBrandHandler($this->brands, new PassThroughRichTextSanitizer()))(new UpdateBrand($id->toString(), '<p>Corona</p>'));

        $brand = $this->brands->get($id);
        self::assertSame('Fender', $brand->name());
        self::assertSame('[sanitized]<p>Corona</p>', $brand->presentation());
    }

    public function testPublishesThenUnpublishesKeepingTheFirstPublicationDate(): void
    {
        $id = $this->create('Fender');
        $workflow = new DomainEditorialWorkflow($this->clock);
        $publish = new PublishBrandHandler($this->brands, $workflow);

        $publish(new PublishBrand($id->toString()));
        $firstPublishedAt = $this->brands->get($id)->firstPublishedAt();
        self::assertEquals($this->clock->now(), $firstPublishedAt);

        (new UnpublishBrandHandler($this->brands, $workflow))(new UnpublishBrand($id->toString()));
        self::assertSame(EditorialStatus::Draft, $this->brands->get($id)->editorialStatus());

        $this->clock->modify('+3 days');
        $publish(new PublishBrand($id->toString()));
        self::assertSame($firstPublishedAt, $this->brands->get($id)->firstPublishedAt());
    }

    public function testDeletesABrandWithoutModels(): void
    {
        $id = $this->create('Fender');

        (new DeleteBrandHandler($this->brands, new StubBrandModels()))(new DeleteBrand($id->toString()));

        self::assertSame([], $this->brands->all());
    }

    public function testRefusesToDeleteABrandWithModels(): void
    {
        $id = $this->create('Fender');

        try {
            (new DeleteBrandHandler($this->brands, new StubBrandModels($id)))(new DeleteBrand($id->toString()));
            self::fail('The brand was deleted.');
        } catch (BrandHasModels) {
            self::assertCount(1, $this->brands->all());
        }
    }

    public function testAnUnknownBrandIsNotFound(): void
    {
        $this->expectException(BrandNotFound::class);

        (new DeleteBrandHandler($this->brands, new StubBrandModels()))(new DeleteBrand(BrandId::generate()->toString()));
    }

    private function create(string $name, string $presentation = ''): BrandId
    {
        $id = BrandId::generate();
        $handler = new CreateBrandHandler($this->brands, new SlugService($this->brands), new PassThroughRichTextSanitizer());
        $handler(new CreateBrand($id->toString(), $name, $presentation));

        return $id;
    }
}
