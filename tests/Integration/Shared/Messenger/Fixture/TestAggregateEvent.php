<?php

declare(strict_types=1);

namespace App\Tests\Integration\Shared\Messenger\Fixture;

use App\Shared\Domain\DomainEvent;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Uid\UuidV7;

final readonly class TestAggregateEvent implements DomainEvent
{
    private function __construct(
        private Uuid $eventId,
        public string $what,
        public string $aggregateId,
        private \DateTimeImmutable $occurredAt,
    ) {
    }

    public static function occurred(string $what, TestAggregateId $id, \DateTimeImmutable $now): self
    {
        return new self(new UuidV7(), $what, $id->toString(), $now);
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
