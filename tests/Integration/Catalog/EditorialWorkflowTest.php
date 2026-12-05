<?php

declare(strict_types=1);

namespace App\Tests\Integration\Catalog;

use App\Catalog\Application\Editorial\EditorialWorkflow;
use App\Catalog\Domain\Brand\Brand;
use App\Catalog\Domain\Brand\BrandId;
use App\Catalog\Domain\Editorial\EditorialStatus;
use App\Catalog\Domain\Editorial\TransitionNotAllowed;
use App\Catalog\Domain\Model\InstrumentType;
use App\Catalog\Domain\Model\Model;
use App\Catalog\Domain\Model\ModelId;
use App\Catalog\Domain\Model\ProductionPeriod;
use App\Catalog\Domain\Slug\Slug;
use App\Catalog\Infrastructure\Workflow\EditorialStatusMarkingStore;
use App\Catalog\Infrastructure\Workflow\SymfonyEditorialWorkflow;
use PHPUnit\Framework\Attributes\CoversClass;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

/**
 * The "editorial_status" state machine of config/packages/workflow.yaml, on a real Brand and Model (AD-8).
 */
#[CoversClass(SymfonyEditorialWorkflow::class)]
#[CoversClass(EditorialStatusMarkingStore::class)]
final class EditorialWorkflowTest extends KernelTestCase
{
    private EditorialWorkflow $workflow;

    protected function setUp(): void
    {
        self::bootKernel();
        $this->workflow = self::getContainer()->get(SymfonyEditorialWorkflow::class);
    }

    public function testPublishingThenUnpublishingKeepsTheFirstPublicationDate(): void
    {
        $brand = $this->brand();

        $this->workflow->publish($brand);
        self::assertSame(EditorialStatus::Published, $brand->editorialStatus());
        $firstPublishedAt = $brand->firstPublishedAt();
        self::assertNotNull($firstPublishedAt);

        $this->workflow->unpublish($brand);
        self::assertSame(EditorialStatus::Draft, $brand->editorialStatus());
        self::assertSame($firstPublishedAt, $brand->firstPublishedAt());

        $this->workflow->publish($brand);
        self::assertSame($firstPublishedAt, $brand->firstPublishedAt());
    }

    public function testAModelIsSupportedAndKeepsItsFirstPublicationDate(): void
    {
        $model = Model::create(
            ModelId::generate(),
            BrandId::generate(),
            'Les Paul',
            Slug::fromString('gibson-les-paul'),
            InstrumentType::ElectricGuitar,
            ProductionPeriod::fromYears(1952, null, 2026),
            '',
        );

        $this->workflow->publish($model);
        $firstPublishedAt = $model->firstPublishedAt();
        self::assertNotNull($firstPublishedAt);

        $this->workflow->unpublish($model);
        $this->workflow->publish($model);
        self::assertSame(EditorialStatus::Published, $model->editorialStatus());
        self::assertSame($firstPublishedAt, $model->firstPublishedAt());
    }

    public function testATransitionThatDoesNotLeaveTheStatusIsRefused(): void
    {
        $brand = $this->brand();
        $this->workflow->publish($brand);

        $this->expectException(TransitionNotAllowed::class);

        $this->workflow->publish($brand);
    }

    public function testADraftCannotBeUnpublished(): void
    {
        $this->expectException(TransitionNotAllowed::class);

        $this->workflow->unpublish($this->brand());
    }

    private function brand(): Brand
    {
        return Brand::create(BrandId::generate(), 'Fender', Slug::fromText('Fender'), '');
    }
}
