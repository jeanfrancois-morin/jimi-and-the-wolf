<?php

declare(strict_types=1);

namespace App\Tests\Unit\Catalog\Fixture;

use App\Catalog\Domain\Model\ModelAppearances;
use App\Catalog\Domain\Model\ModelId;

/**
 * Answers for the models given as heard in appearances.
 */
final readonly class StubModelAppearances implements ModelAppearances
{
    /** @var list<string> */
    private array $modelIdsWithAppearances;

    public function __construct(ModelId ...$modelIdsWithAppearances)
    {
        $this->modelIdsWithAppearances = array_map(static fn (ModelId $id): string => $id->toString(), array_values($modelIdsWithAppearances));
    }

    public function hasAppearances(ModelId $modelId): bool
    {
        return \in_array($modelId->toString(), $this->modelIdsWithAppearances, true);
    }
}
