<?php

declare(strict_types=1);

namespace App\Tests\Integration\Shared\Messenger\Fixture;

use App\Shared\Domain\AggregateRoot;

/**
 * Test-only aggregate, mapped in XML under tests/ (test environment only).
 */
class TestAggregate extends AggregateRoot
{
    private function __construct(
        private string $id,
        private string $name,
    ) {
    }

    public static function create(TestAggregateId $id, string $name, \DateTimeImmutable $now): self
    {
        $aggregate = new self($id->toString(), $name);
        $aggregate->recordThat(TestAggregateEvent::occurred('created', $id, $now));

        return $aggregate;
    }

    /**
     * Records an event that the async transport cannot serialize: sending it fails.
     */
    public static function createWithUnsendableEvent(TestAggregateId $id, string $name, \DateTimeImmutable $now): self
    {
        $aggregate = new self($id->toString(), $name);
        $aggregate->recordThat(new UnsendableTestEvent($now));

        return $aggregate;
    }

    public function markRemoved(\DateTimeImmutable $now): void
    {
        $this->recordThat(TestAggregateEvent::occurred('removed', $this->id(), $now));
    }

    public function rename(string $name, \DateTimeImmutable $now): void
    {
        $this->name = $name;
        $this->recordThat(TestAggregateEvent::occurred('renamed', $this->id(), $now));
    }

    public function id(): TestAggregateId
    {
        return TestAggregateId::fromString($this->id);
    }

    public function name(): string
    {
        return $this->name;
    }
}
