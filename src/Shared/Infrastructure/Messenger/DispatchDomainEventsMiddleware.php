<?php

declare(strict_types=1);

namespace App\Shared\Infrastructure\Messenger;

use App\Shared\Application\Bus\DomainEventCollector;
use App\Shared\Application\Bus\EventBus;
use Symfony\Component\Messenger\Envelope;
use Symfony\Component\Messenger\Middleware\MiddlewareInterface;
use Symfony\Component\Messenger\Middleware\StackInterface;

/**
 * The only place where domain events leave the aggregates (AD-14).
 *
 * Placed on command.bus right after doctrine_transaction: it runs the handler,
 * then sends the events recorded by the tracked aggregates to event.bus, still
 * inside the transaction. The outbox insert is therefore committed or rolled
 * back together with the writes.
 */
final readonly class DispatchDomainEventsMiddleware implements MiddlewareInterface
{
    public function __construct(
        private DomainEventCollector $collector,
        private EventBus $eventBus,
    ) {
    }

    public function handle(Envelope $envelope, StackInterface $stack): Envelope
    {
        try {
            $envelope = $stack->next()->handle($envelope, $stack);
        } catch (\Throwable $exception) {
            // The transaction is rolled back: the events of the failed command are dropped,
            // so they never leak into the next command handled by the same process.
            $this->collector->releaseEvents();

            throw $exception;
        }

        $events = $this->collector->releaseEvents();
        if ([] !== $events) {
            $this->eventBus->publish(...$events);
        }

        return $envelope;
    }
}
