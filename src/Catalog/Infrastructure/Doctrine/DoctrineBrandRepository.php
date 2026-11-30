<?php

declare(strict_types=1);

namespace App\Catalog\Infrastructure\Doctrine;

use App\Catalog\Domain\Brand\Brand;
use App\Catalog\Domain\Brand\BrandId;
use App\Catalog\Domain\Brand\BrandNotFound;
use App\Catalog\Domain\Brand\BrandRepository;
use Doctrine\ORM\EntityManagerInterface;

final readonly class DoctrineBrandRepository implements BrandRepository
{
    public function __construct(private EntityManagerInterface $entityManager)
    {
    }

    public function add(Brand $brand): void
    {
        // Persist only: the doctrine_transaction middleware of command.bus flushes and commits.
        $this->entityManager->persist($brand);
    }

    public function get(BrandId $id): Brand
    {
        return $this->entityManager->find(Brand::class, $id->toString()) ?? throw BrandNotFound::id($id);
    }

    public function remove(Brand $brand): void
    {
        $this->entityManager->remove($brand);
    }
}
