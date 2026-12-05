<?php

declare(strict_types=1);

namespace App\Catalog\Domain\Model;

/**
 * Tells whether a model is heard in appearances: such a model cannot be deleted (AD-6).
 */
interface ModelAppearances
{
    public function hasAppearances(ModelId $modelId): bool;
}
