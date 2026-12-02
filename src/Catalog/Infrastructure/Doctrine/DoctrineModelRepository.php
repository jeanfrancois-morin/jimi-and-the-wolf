<?php

declare(strict_types=1);

namespace App\Catalog\Infrastructure\Doctrine;

use App\Catalog\Domain\Model\Model;
use App\Catalog\Domain\Model\ModelId;
use App\Catalog\Domain\Model\ModelNotFound;
use App\Catalog\Domain\Model\ModelRepository;
use Doctrine\ORM\EntityManagerInterface;

final readonly class DoctrineModelRepository implements ModelRepository
{
    public function __construct(private EntityManagerInterface $entityManager)
    {
    }

    public function add(Model $model): void
    {
        // Persist only: the doctrine_transaction middleware of command.bus flushes and commits.
        $this->entityManager->persist($model);
    }

    public function get(ModelId $id): Model
    {
        return $this->entityManager->find(Model::class, $id->toString()) ?? throw ModelNotFound::id($id);
    }

    public function remove(Model $model): void
    {
        $this->entityManager->remove($model);
    }
}
