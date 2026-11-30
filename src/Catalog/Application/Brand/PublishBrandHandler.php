<?php

declare(strict_types=1);

namespace App\Catalog\Application\Brand;

use App\Catalog\Application\Editorial\EditorialWorkflow;
use App\Catalog\Domain\Brand\BrandId;
use App\Catalog\Domain\Brand\BrandNotFound;
use App\Catalog\Domain\Brand\BrandRepository;
use App\Catalog\Domain\Editorial\TransitionNotAllowed;

final readonly class PublishBrandHandler
{
    public function __construct(
        private BrandRepository $brands,
        private EditorialWorkflow $workflow,
    ) {
    }

    /**
     * @throws BrandNotFound
     * @throws TransitionNotAllowed
     */
    public function __invoke(PublishBrand $command): void
    {
        $this->workflow->publish($this->brands->get(BrandId::fromString($command->brandId)));
    }
}
