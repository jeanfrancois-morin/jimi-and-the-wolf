<?php

declare(strict_types=1);

namespace App\Shared\Application\Bus;

use App\Shared\Domain\DomainEvent;

/**
 * Releases the events recorded by the aggregates touched by the current command.
 */
interface DomainEventCollector
{
    /**
     * @return list<DomainEvent>
     */
    public function releaseEvents(): array;
}
