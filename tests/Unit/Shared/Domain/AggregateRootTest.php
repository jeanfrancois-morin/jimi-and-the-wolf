<?php

declare(strict_types=1);

namespace App\Tests\Unit\Shared\Domain;

use App\Shared\Domain\AggregateRoot;
use App\Tests\Unit\Shared\Fixture\SampleAggregate;
use App\Tests\Unit\Shared\Fixture\SampleEvent;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(AggregateRoot::class)]
final class AggregateRootTest extends TestCase
{
    public function testReleasesRecordedEventsInOrder(): void
    {
        $aggregate = new SampleAggregate();
        $aggregate->happen('first');
        $aggregate->happen('second');

        $events = $aggregate->releaseEvents();

        self::assertCount(2, $events);
        self::assertInstanceOf(SampleEvent::class, $events[0]);
        self::assertInstanceOf(SampleEvent::class, $events[1]);
        self::assertSame('first', $events[0]->label);
        self::assertSame('second', $events[1]->label);
    }

    public function testReleasingForgetsTheEvents(): void
    {
        $aggregate = new SampleAggregate();
        $aggregate->happen('once');
        $aggregate->releaseEvents();

        self::assertSame([], $aggregate->releaseEvents());
    }

    public function testAFreshAggregateHasNoEvent(): void
    {
        self::assertSame([], (new SampleAggregate())->releaseEvents());
    }
}
