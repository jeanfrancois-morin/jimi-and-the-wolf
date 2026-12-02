<?php

declare(strict_types=1);

namespace App\Catalog\Application\Model;

/**
 * Changes everything but the name of a model, which only changes through RenameModel (AD-10, story 1.12).
 */
final readonly class UpdateModel
{
    /**
     * @param string $instrumentType the slug of an InstrumentType
     */
    public function __construct(
        public string $modelId,
        public string $brandId,
        public string $instrumentType,
        public ?int $productionStartYear,
        public ?int $productionEndYear = null,
        public string $article = '',
    ) {
    }
}
