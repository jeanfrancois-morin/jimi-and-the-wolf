<?php

declare(strict_types=1);

namespace App\Shared\Domain;

/**
 * Base class of every aggregate root: it records the domain events it emits.
 *
 * Only the command bus releases them (AD-14): no handler nor Doctrine listener
 * dispatches a domain event itself.
 */
abstract class AggregateRoot
{
    /** @var list<DomainEvent> */
    private array $recordedEvents = [];

    final protected function recordThat(DomainEvent $event): void
    {
        $this->recordedEvents[] = $event;
    }

    /**
     * Returns the recorded events, in order, and forgets them.
     *
     * @return list<DomainEvent>
     */
    final public function releaseEvents(): array
    {
        $events = $this->recordedEvents;
        $this->recordedEvents = [];

        return $events;
    }
}
