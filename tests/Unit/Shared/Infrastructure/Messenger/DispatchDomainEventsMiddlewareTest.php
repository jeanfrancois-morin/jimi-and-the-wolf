<?php

declare(strict_types=1);

namespace App\Tests\Unit\Shared\Infrastructure\Messenger;

use App\Shared\Application\Bus\DomainEventCollector;
use App\Shared\Infrastructure\Messenger\DispatchDomainEventsMiddleware;
use App\Tests\Unit\Shared\Fixture\SampleAggregate;
use App\Tests\Unit\Shared\Fixture\SampleEvent;
use App\Tests\Unit\Shared\Fixture\SpyEventBus;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Messenger\Envelope;
use Symfony\Component\Messenger\Middleware\MiddlewareInterface;
use Symfony\Component\Messenger\Middleware\StackInterface;
use Symfony\Component\Messenger\Middleware\StackMiddleware;

#[CoversClass(DispatchDomainEventsMiddleware::class)]
final class DispatchDomainEventsMiddlewareTest extends TestCase
{
    private SampleAggregate $aggregate;

    private SpyEventBus $eventBus;

    private DispatchDomainEventsMiddleware $middleware;

    protected function setUp(): void
    {
        $this->aggregate = new SampleAggregate();
        $aggregate = $this->aggregate;
        $collector = new class($aggregate) implements DomainEventCollector {
            public function __construct(private SampleAggregate $aggregate)
            {
            }

            public function releaseEvents(): array
            {
                return $this->aggregate->releaseEvents();
            }
        };

        $this->eventBus = new SpyEventBus();
        $this->middleware = new DispatchDomainEventsMiddleware($collector, $this->eventBus);
    }

    public function testPublishesTheEventsRecordedByTheHandler(): void
    {
        $this->handle(function (): void {
            $this->aggregate->happen('created');
            self::assertSame([], $this->eventBus->published, 'Events are published after the handler, not during.');
        });

        self::assertCount(1, $this->eventBus->published);
        self::assertInstanceOf(SampleEvent::class, $this->eventBus->published[0]);
        self::assertSame('created', $this->eventBus->published[0]->label);
    }

    public function testPublishesNothingWithoutEvent(): void
    {
        $this->handle(static function (): void {
        });

        self::assertSame([], $this->eventBus->published);
    }

    public function testDropsTheEventsOfAFailedHandlerAndRethrows(): void
    {
        $failure = new \RuntimeException('Handler failed.');

        try {
            $this->handle(function () use ($failure): void {
                $this->aggregate->happen('lost');

                throw $failure;
            });
            self::fail('The exception must bubble up.');
        } catch (\RuntimeException $caught) {
            self::assertSame($failure, $caught);
        }

        self::assertSame([], $this->eventBus->published);
        self::assertSame([], $this->aggregate->releaseEvents(), 'The events of the failed command are discarded.');
    }

    private function handle(\Closure $handler): void
    {
        $tail = new class($handler) implements MiddlewareInterface {
            public function __construct(private \Closure $handler)
            {
            }

            public function handle(Envelope $envelope, StackInterface $stack): Envelope
            {
                ($this->handler)();

                return $envelope;
            }
        };

        $this->middleware->handle(new Envelope(new \stdClass()), new StackMiddleware($tail));
    }
}
