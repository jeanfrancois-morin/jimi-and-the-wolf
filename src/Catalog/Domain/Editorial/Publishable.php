<?php

declare(strict_types=1);

namespace App\Catalog\Domain\Editorial;

/**
 * A record with an editorial status: Brand, then Model and Appearance (AD-8).
 *
 * The workflow decides which transitions exist; the record keeps its own invariants.
 */
interface Publishable
{
    public function editorialStatus(): EditorialStatus;

    /**
     * Sets firstPublishedAt on the first publication; never clears it.
     *
     * @throws TransitionNotAllowed when already published
     */
    public function publish(\DateTimeImmutable $now): void;

    /**
     * @throws TransitionNotAllowed when already a draft
     */
    public function unpublish(): void;

    public function firstPublishedAt(): ?\DateTimeImmutable;
}
