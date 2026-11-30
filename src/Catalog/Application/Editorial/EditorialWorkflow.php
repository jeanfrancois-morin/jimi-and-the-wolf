<?php

declare(strict_types=1);

namespace App\Catalog\Application\Editorial;

use App\Catalog\Domain\Editorial\Publishable;
use App\Catalog\Domain\Editorial\TransitionNotAllowed;

/**
 * Applies the transitions of the "editorial_status" workflow (AD-8).
 */
interface EditorialWorkflow
{
    /**
     * @throws TransitionNotAllowed
     */
    public function publish(Publishable $subject): void;

    /**
     * @throws TransitionNotAllowed
     */
    public function unpublish(Publishable $subject): void;
}
