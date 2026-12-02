<?php

declare(strict_types=1);

namespace App\Catalog\Domain\Brand;

use App\Catalog\Domain\Editorial\EditorialStatus;
use App\Catalog\Domain\Editorial\Publishable;
use App\Catalog\Domain\Editorial\TransitionNotAllowed;
use App\Catalog\Domain\Slug\Slug;
use App\Shared\Domain\AggregateRoot;

/**
 * The maker of models (Fender, Gibson…). Born a draft (AD-8), its slug never changes
 * outside RenameBrand (AD-10, story 1.12).
 */
class Brand extends AggregateRoot implements Publishable
{
    public const int NAME_MAX_LENGTH = 150;

    private function __construct(
        private string $id,
        private string $name,
        private string $slug,
        private string $presentation,
        private EditorialStatus $status,
        private ?\DateTimeImmutable $firstPublishedAt,
    ) {
    }

    /**
     * @param string $name         normalized here (normalizeName()), whatever the caller did
     * @param string $presentation sanitized HTML, empty when there is none
     *
     * @throws InvalidBrandName
     */
    public static function create(BrandId $id, string $name, Slug $slug, string $presentation): self
    {
        return new self($id->toString(), self::normalizeName($name), $slug->toString(), $presentation, EditorialStatus::Draft, null);
    }

    /**
     * Trims the name and reduces its inner spaces to one.
     *
     * @throws InvalidBrandName
     */
    public static function normalizeName(string $name): string
    {
        // preg_* return null or false on invalid UTF-8: refused as well.
        $collapsed = preg_replace('/[\s\p{Z}]+/u', ' ', $name);
        if (null === $collapsed) {
            throw InvalidBrandName::forbiddenCharacter();
        }

        $normalized = trim($collapsed);
        if ('' === $normalized) {
            throw InvalidBrandName::empty();
        }

        if (0 !== preg_match('/\p{C}/u', $normalized)) {
            throw InvalidBrandName::forbiddenCharacter();
        }

        if (mb_strlen($normalized, 'UTF-8') > self::NAME_MAX_LENGTH) {
            throw InvalidBrandName::tooLong(self::NAME_MAX_LENGTH);
        }

        if (1 !== preg_match('/[\p{L}\p{N}]/u', $normalized)) {
            throw InvalidBrandName::noLetterOrDigit();
        }

        return $normalized;
    }

    /**
     * @param string $presentation sanitized HTML, empty when there is none
     */
    public function changePresentation(string $presentation): void
    {
        $this->presentation = $presentation;
    }

    /**
     * A brand that still makes models cannot be deleted (AD-6).
     *
     * @throws BrandHasModels
     */
    public function assertCanBeDeleted(BrandModels $models): void
    {
        if ($models->hasModels($this->id())) {
            throw BrandHasModels::brand($this->id());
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

    public function id(): BrandId
    {
        return BrandId::fromString($this->id);
    }

    public function name(): string
    {
        return $this->name;
    }

    public function slug(): Slug
    {
        return Slug::fromString($this->slug);
    }

    public function presentation(): string
    {
        return $this->presentation;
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
