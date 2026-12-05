<?php

declare(strict_types=1);

namespace App\Catalog\Domain\Model;

use App\Catalog\Domain\Brand\BrandId;
use App\Catalog\Domain\Editorial\EditorialStatus;
use App\Catalog\Domain\Editorial\Publishable;
use App\Catalog\Domain\Editorial\TransitionNotAllowed;
use App\Catalog\Domain\Naming\InvalidRecordName;
use App\Catalog\Domain\Naming\RecordName;
use App\Catalog\Domain\Slug\Slug;
use App\Shared\Domain\AggregateRoot;

/**
 * A model of instrument (Les Paul, Precision Bass…), made by a brand it knows by id only (AD-3).
 *
 * Its name is the short one ("Les Paul"): pages show it after the brand name ("Gibson Les Paul"),
 * and its slug was built from both at its creation. Born a draft (AD-8); neither the name nor the
 * slug change outside RenameModel (AD-10, story 1.12), even when the brand changes.
 */
class Model extends AggregateRoot implements Publishable
{
    public const int NAME_MAX_LENGTH = RecordName::MAX_LENGTH;

    private function __construct(
        private string $id,
        private string $brandId,
        private string $name,
        private string $slug,
        private InstrumentType $instrumentType,
        private int $productionStartYear,
        private ?int $productionEndYear,
        private string $article,
        private EditorialStatus $status,
        private ?\DateTimeImmutable $firstPublishedAt,
    ) {
    }

    /**
     * @param string $name    normalized here (RecordName::normalize()), whatever the caller did
     * @param string $article sanitized HTML, empty when there is none
     *
     * @throws InvalidRecordName
     */
    public static function create(
        ModelId $id,
        BrandId $brandId,
        string $name,
        Slug $slug,
        InstrumentType $instrumentType,
        ProductionPeriod $period,
        string $article,
    ): self {
        return new self(
            $id->toString(),
            $brandId->toString(),
            RecordName::normalize($name),
            $slug->toString(),
            $instrumentType,
            $period->startYear(),
            $period->endYear(),
            $article,
            EditorialStatus::Draft,
            null,
        );
    }

    /**
     * Everything but the name, which only changes through RenameModel (AD-10).
     *
     * @param string $article sanitized HTML, empty when there is none
     */
    public function changeDetails(BrandId $brandId, InstrumentType $instrumentType, ProductionPeriod $period, string $article): void
    {
        $this->brandId = $brandId->toString();
        $this->instrumentType = $instrumentType;
        $this->productionStartYear = $period->startYear();
        $this->productionEndYear = $period->endYear();
        $this->article = $article;
    }

    /**
     * A model heard in appearances cannot be deleted (AD-6).
     *
     * @throws ModelHasAppearances
     */
    public function assertCanBeDeleted(ModelAppearances $appearances): void
    {
        if ($appearances->hasAppearances($this->id())) {
            throw ModelHasAppearances::model($this->id());
        }
    }

    public function publish(\DateTimeImmutable $now): void
    {
        if (EditorialStatus::Published === $this->status) {
            throw TransitionNotAllowed::from($this->status, 'publish');
        }

        $this->status = EditorialStatus::Published;
        $this->firstPublishedAt ??= $now;
    }

    public function unpublish(): void
    {
        if (EditorialStatus::Draft === $this->status) {
            throw TransitionNotAllowed::from($this->status, 'unpublish');
        }

        $this->status = EditorialStatus::Draft;
    }

    public function id(): ModelId
    {
        return ModelId::fromString($this->id);
    }

    public function brandId(): BrandId
    {
        return BrandId::fromString($this->brandId);
    }

    public function name(): string
    {
        return $this->name;
    }

    public function slug(): Slug
    {
        return Slug::fromString($this->slug);
    }

    public function instrumentType(): InstrumentType
    {
        return $this->instrumentType;
    }

    public function productionPeriod(): ProductionPeriod
    {
        return ProductionPeriod::restore($this->productionStartYear, $this->productionEndYear);
    }

    public function article(): string
    {
        return $this->article;
    }

    public function editorialStatus(): EditorialStatus
    {
        return $this->status;
    }

    public function isPublished(): bool
    {
        return EditorialStatus::Published === $this->status;
    }

    public function firstPublishedAt(): ?\DateTimeImmutable
    {
        return $this->firstPublishedAt;
    }
}
