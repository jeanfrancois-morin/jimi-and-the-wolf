<?php

declare(strict_types=1);

namespace App\Catalog\Application\Model;

use App\Catalog\Application\Editorial\EditorialWorkflow;
use App\Catalog\Domain\Editorial\TransitionNotAllowed;
use App\Catalog\Domain\Model\ModelId;
use App\Catalog\Domain\Model\ModelNotFound;
use App\Catalog\Domain\Model\ModelRepository;

final readonly class UnpublishModelHandler
{
    public function __construct(
        private ModelRepository $models,
        private EditorialWorkflow $workflow,
    ) {
    }

    /**
     * @throws ModelNotFound
     * @throws TransitionNotAllowed
     */
    public function __invoke(UnpublishModel $command): void
    {
        $this->workflow->unpublish($this->models->get(ModelId::fromString($command->modelId)));
    }
}
