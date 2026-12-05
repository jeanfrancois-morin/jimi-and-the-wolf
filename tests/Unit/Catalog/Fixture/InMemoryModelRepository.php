<?php

declare(strict_types=1);

namespace App\Tests\Unit\Catalog\Fixture;

use App\Catalog\Domain\Model\Model;
use App\Catalog\Domain\Model\ModelId;
use App\Catalog\Domain\Model\ModelNotFound;
use App\Catalog\Domain\Model\ModelRepository;
use App\Catalog\Domain\Slug\Slug;
use App\Catalog\Domain\Slug\SlugRegistry;
use App\Catalog\Domain\Slug\SlugScope;

/**
 * Models in memory, which also answers for the slugs of the "model" scope.
 */
final class InMemoryModelRepository implements ModelRepository, SlugRegistry
{
    /** @var array<string, Model> indexed by id */
    private array $models = [];

    public function add(Model $model): void
    {
        $this->models[$model->id()->toString()] = $model;
    }

    public function get(ModelId $id): Model
    {
        return $this->models[$id->toString()] ?? throw ModelNotFound::id($id);
    }

    public function remove(Model $model): void
    {
        unset($this->models[$model->id()->toString()]);
    }

    public function isTaken(SlugScope $scope, Slug $slug): bool
    {
        foreach ($this->models as $model) {
            if ($model->slug()->equals($slug)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @return list<Model>
     */
    public function all(): array
    {
        return array_values($this->models);
    }
}
