<?php

declare(strict_types=1);

namespace App\Catalog\Infrastructure\Doctrine;

use App\Catalog\Domain\Model\ModelAppearances;
use App\Catalog\Domain\Model\ModelId;

/**
 * Appearances do not exist yet: no model has any. Story 1.7 replaces this with a query on the appearance table.
 */
final readonly class DoctrineModelAppearances implements ModelAppearances
{
    public function hasAppearances(ModelId $modelId): bool
    {
        return false;
    }
}
