<?php

declare(strict_types=1);

namespace App\Tests\Integration\Catalog;

use App\Catalog\Application\Editorial\EditorialWorkflow;
use App\Catalog\Domain\Brand\Brand;
use App\Catalog\Domain\Brand\BrandId;
use App\Catalog\Domain\Editorial\EditorialStatus;
use App\Catalog\Domain\Editorial\TransitionNotAllowed;
use App\Catalog\Domain\Slug\Slug;
use App\Catalog\Infrastructure\Workflow\EditorialStatusMarkingStore;
use App\Catalog\Infrastructure\Workflow\SymfonyEditorialWorkflow;
use PHPUnit\Framework\Attributes\CoversClass;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

/**
 * The "editorial_status" state machine of config/packages/workflow.yaml, on a real Brand (AD-8).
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
