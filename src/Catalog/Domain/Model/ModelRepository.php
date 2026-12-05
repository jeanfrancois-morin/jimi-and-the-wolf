<?php

declare(strict_types=1);

namespace App\Catalog\Domain\Model;

interface ModelRepository
{
    /**
     * Adds a new model. The command bus transaction writes it.
     */
    public function add(Model $model): void;

    /**
     * @throws ModelNotFound
     */
    public function get(ModelId $id): Model;

    /**
     * Removes a model. The command bus transaction writes it.
     */
    public function remove(Model $model): void;
}
