<?php

declare(strict_types=1);

namespace App\Tests\Architecture\Fixture\src\Catalog\Domain;

use Doctrine\ORM\EntityManagerInterface;

/**
 * Deliberate violation of AD-2: a Domain class that imports Doctrine.
 */
final readonly class ImpureAggregate
{
    public function __construct(
        public EntityManagerInterface $entityManager,
    ) {
    }
}
