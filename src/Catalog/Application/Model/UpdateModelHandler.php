<?php

declare(strict_types=1);

namespace App\Catalog\Application\Model;

use App\Catalog\Application\RichText\RichTextSanitizer;
use App\Catalog\Domain\Brand\Brand;
use App\Catalog\Domain\Model\InstrumentType;
use App\Catalog\Domain\Model\InvalidProductionPeriod;
use App\Catalog\Domain\Model\ModelId;
use App\Catalog\Domain\Model\ModelNotFound;
use App\Catalog\Domain\Model\ModelRepository;
use App\Catalog\Domain\Model\ProductionPeriod;
use App\Catalog\Domain\Model\UnknownInstrumentType;
use App\Catalog\Domain\Model\UnknownModelBrand;
use App\Shared\Application\Validation\InputChecks;
use App\Shared\Application\Validation\InvalidInput;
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
     * @throws InvalidInput            when several of the above are refused at once
     */
    public function __invoke(UpdateModel $command): void
    {
        $model = $this->models->get(ModelId::fromString($command->modelId));

        $checks = new InputChecks();
        $brand = $checks->run(fn (): Brand => $this->brands->get($command->brandId));
        $type = $checks->run(static fn (): InstrumentType => InstrumentType::fromSlug($command->instrumentType));
        $period = $checks->run(fn (): ProductionPeriod => ProductionPeriod::fromYears(
            $command->productionStartYear,
            $command->productionEndYear,
            (int) $this->clock->now()->format('Y'),
        ));
        $checks->throwIfAnyFailed();
        \assert(null !== $brand && null !== $type && null !== $period);

        $model->changeDetails($brand->id(), $type, $period, $this->sanitizer->sanitize($command->article));
    }
}
