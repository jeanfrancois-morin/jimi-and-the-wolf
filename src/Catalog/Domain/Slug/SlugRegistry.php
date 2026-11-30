<?php

declare(strict_types=1);

namespace App\Catalog\Domain\Slug;

/**
 * Tells whether a slug is already used in a scope.
 *
 * AD-10: a slug kept in the history table (renamings, deletion traces) is taken as well;
 * that table comes with stories 1.7 and 1.12.
 */
interface SlugRegistry
{
    public function isTaken(SlugScope $scope, Slug $slug): bool;
}
