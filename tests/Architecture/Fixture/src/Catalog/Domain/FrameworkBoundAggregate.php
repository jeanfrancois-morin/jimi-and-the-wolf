<?php

declare(strict_types=1);

namespace App\Tests\Architecture\Fixture\src\Catalog\Domain;

use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Uid\Uuid;

/**
 * Deliberate violation of AD-2: a Domain class that imports a Symfony class other
 * than the Uid component (Uuid itself stays allowed).
 */
final readonly class FrameworkBoundAggregate
{
    public function __construct(
        public Uuid $id,
        public MessageBusInterface $bus,
    ) {
    }
}
