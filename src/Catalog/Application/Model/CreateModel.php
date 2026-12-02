<?php

declare(strict_types=1);

namespace App\Catalog\Application\Model;

final readonly class CreateModel
{
    /**
     * @param string $instrumentType the slug of an InstrumentType
     */
    public function __construct(
        public string $modelId,
        public string $brandId,
        public string $name,
        public string $instrumentType,
        public ?int $productionStartYear,
        public ?int $productionEndYear = null,
        public string $article = '',
    ) {
    }
}
