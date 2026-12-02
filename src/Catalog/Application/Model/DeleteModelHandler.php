<?php

declare(strict_types=1);

namespace App\Catalog\Application\Model;

use App\Catalog\Domain\Model\ModelAppearances;
use App\Catalog\Domain\Model\ModelHasAppearances;
use App\Catalog\Domain\Model\ModelId;
use App\Catalog\Domain\Model\ModelNotFound;
use App\Catalog\Domain\Model\ModelRepository;

final readonly class DeleteModelHandler
{
    public function __construct(
        private ModelRepository $models,
        private ModelAppearances $appearances,
    ) {
    }

    /**
     * @throws ModelNotFound
     * @throws ModelHasAppearances
     */
    public function __invoke(DeleteModel $command): void
    {
        $model = $this->models->get(ModelId::fromString($command->modelId));
        $model->assertCanBeDeleted($this->appearances);

        $this->models->remove($model);
    }
}
