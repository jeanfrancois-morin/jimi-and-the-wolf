<?php

declare(strict_types=1);

namespace App\Tests\Unit\Shared\Fixture;

use App\Shared\Domain\DomainEvent;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Uid\UuidV7;

final readonly class SampleEvent implements DomainEvent
{
    private Uuid $eventId;

    public function __construct(
        public string $label,
        private \DateTimeImmutable $occurredAt = new \DateTimeImmutable('2026-11-29 12:00:00 UTC'),
    ) {
        $this->eventId = new UuidV7();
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
