<?php

declare(strict_types=1);

namespace App\Shared\Application\Bus;

use App\Shared\Domain\DomainEvent;

/**
 * Publishes domain events to the asynchronous outbox (AD-14).
 *
 * Only the command bus calls it: use case handlers never publish events themselves.
 */
interface EventBus
{
    public function publish(DomainEvent ...$events): void;
}
