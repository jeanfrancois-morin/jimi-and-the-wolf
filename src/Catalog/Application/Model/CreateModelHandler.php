<?php

declare(strict_types=1);

namespace App\Catalog\Application\Model;

use App\Catalog\Application\RichText\RichTextSanitizer;
use App\Catalog\Domain\Brand\Brand;
use App\Catalog\Domain\Model\InstrumentType;
use App\Catalog\Domain\Model\InvalidProductionPeriod;
use App\Catalog\Domain\Model\Model;
use App\Catalog\Domain\Model\ModelId;
use App\Catalog\Domain\Model\ModelRepository;
use App\Catalog\Domain\Model\ProductionPeriod;
use App\Catalog\Domain\Model\UnknownInstrumentType;
use App\Catalog\Domain\Model\UnknownModelBrand;
use App\Catalog\Domain\Naming\InvalidRecordName;
use App\Catalog\Domain\Naming\RecordName;
use App\Catalog\Domain\Slug\Slug;
use App\Catalog\Domain\Slug\SlugScope;
use App\Catalog\Domain\Slug\SlugService;
use App\Catalog\Domain\Slug\UnsluggableText;
use App\Shared\Application\Validation\InputChecks;
use App\Shared\Application\Validation\InvalidInput;
use Psr\Clock\ClockInterface;

/**
 * Creates a draft model with a unique slug built from its brand and its name (AD-8, AD-10):
 * "Les Paul" by Gibson gets "gibson-les-paul".
 */
final readonly class CreateModelHandler
{
    public function __construct(
        private ModelRepository $models,
        private ModelBrands $brands,
        private SlugService $slugs,
        private RichTextSanitizer $sanitizer,
        private ClockInterface $clock,
    ) {
    }

    /**
     * @throws InvalidRecordName
     * @throws UnknownModelBrand
     * @throws UnknownInstrumentType
     * @throws InvalidProductionPeriod
     * @throws InvalidInput            when several of the above are refused at once
     */
    public function __invoke(CreateModel $command): void
    {
        $checks = new InputChecks();
        $name = $checks->run(static fn (): string => RecordName::normalize($command->name));
        $brand = $checks->run(fn (): Brand => $this->brands->get($command->brandId));
        $type = $checks->run(static fn (): InstrumentType => InstrumentType::fromSlug($command->instrumentType));
        $period = $checks->run(fn (): ProductionPeriod => ProductionPeriod::fromYears(
            $command->productionStartYear,
            $command->productionEndYear,
            (int) $this->clock->now()->format('Y'),
        ));
        $checks->throwIfAnyFailed();
        \assert(null !== $name && null !== $brand && null !== $type && null !== $period);

        try {
            // The name alone must give a slug: otherwise the slug would be the brand's ("gibson").
            Slug::fromText($name);
            $slug = $this->slugs->uniqueSlug(SlugScope::Model, $brand->name().' '.$name);
        } catch (UnsluggableText) {
            throw InvalidRecordName::noLetterOrDigit();
        }

        $this->models->add(Model::create(
            ModelId::fromString($command->modelId),
            $brand->id(),
            $name,
            $slug,
            $type,
            $period,
            $this->sanitizer->sanitize($command->article),
        ));
    }
}
