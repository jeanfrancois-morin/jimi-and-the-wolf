<?php

declare(strict_types=1);

namespace App\Catalog\Application\Model;

use App\Catalog\Application\RichText\RichTextSanitizer;
use App\Catalog\Domain\Model\InstrumentType;
use App\Catalog\Domain\Model\InvalidProductionPeriod;
use App\Catalog\Domain\Model\ModelId;
use App\Catalog\Domain\Model\ModelNotFound;
use App\Catalog\Domain\Model\ModelRepository;
use App\Catalog\Domain\Model\ProductionPeriod;
use App\Catalog\Domain\Model\UnknownInstrumentType;
use App\Catalog\Domain\Model\UnknownModelBrand;
use Psr\Clock\ClockInterface;

final readonly class UpdateModelHandler
{
    public function __construct(
        private ModelRepository $models,
        private ModelBrands $brands,
        private RichTextSanitizer $sanitizer,
        private ClockInterface $clock,
    ) {
    }

    /**
     * @throws ModelNotFound
     * @throws UnknownModelBrand
     * @throws UnknownInstrumentType
     * @throws InvalidProductionPeriod
     */
    public function __invoke(UpdateModel $command): void
    {
        $model = $this->models->get(ModelId::fromString($command->modelId));

        $model->changeDetails(
            $this->brands->get($command->brandId)->id(),
            InstrumentType::fromSlug($command->instrumentType),
            ProductionPeriod::fromYears(
                $command->productionStartYear,
                $command->productionEndYear,
                (int) $this->clock->now()->format('Y'),
            ),
            $this->sanitizer->sanitize($command->article),
        );
    }
}
