<?php

declare(strict_types=1);

namespace App\Tests\Integration\Shared\Messenger\Fixture;

use App\Shared\Domain\DomainEvent;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Uid\UuidV7;

/**
 * Carries a closure, which PHP cannot serialize: the async transport fails to send it.
 */
final readonly class UnsendableTestEvent implements DomainEvent
{
    private Uuid $eventId;
    public \Closure $unserializable;

    public function __construct(
        private \DateTimeImmutable $occurredAt,
    ) {
        $this->eventId = new UuidV7();
        $this->unserializable = static fn (): null => null;
    }

    public function eventId(): Uuid
    {
        return $this->eventId;
    }

    public function occurredAt(): \DateTimeImmutable
    {
        return $this->occurredAt;
    }
}
