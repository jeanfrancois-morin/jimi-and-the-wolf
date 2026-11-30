<?php

declare(strict_types=1);

namespace App\Tests\Integration\Shared\Messenger;

use App\Shared\Application\Bus\CommandBus;
use App\Shared\Infrastructure\Messenger\DispatchDomainEventsMiddleware;
use App\Shared\Infrastructure\Messenger\DoctrineDomainEventCollector;
use App\Shared\Infrastructure\Messenger\MessengerCommandBus;
use App\Shared\Infrastructure\Messenger\MessengerEventBus;
use App\Tests\Integration\Shared\Messenger\Fixture\Command\CreateTestAggregate;
use App\Tests\Integration\Shared\Messenger\Fixture\Command\DoNothing;
use App\Tests\Integration\Shared\Messenger\Fixture\Command\RemoveTestAggregate;
use App\Tests\Integration\Shared\Messenger\Fixture\Command\RenameTestAggregate;
use App\Tests\Integration\Shared\Messenger\Fixture\TestAggregateEvent;
use App\Tests\Integration\Shared\Messenger\Fixture\TestAggregateId;
use App\Tests\Integration\Shared\Messenger\Fixture\TestHandlerFailed;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\Attributes\CoversClass;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

/**
 * Command bus, domain events and outbox, against the real PostgreSQL test database (AD-14).
 */
#[CoversClass(MessengerCommandBus::class)]
#[CoversClass(MessengerEventBus::class)]
#[CoversClass(DispatchDomainEventsMiddleware::class)]
#[CoversClass(DoctrineDomainEventCollector::class)]
final class CommandBusOutboxTest extends KernelTestCase
{
    private CommandBus $commandBus;
    private EntityManagerInterface $entityManager;
    private Connection $connection;

    public static function setUpBeforeClass(): void
    {
        self::bootKernel();
        // The outbox table comes from the migrations only (run them on the test database first),
        // so a broken migration fails these tests. The test aggregate table is test-only.
        self::entityManager()->getConnection()->executeStatement(
            'CREATE TABLE IF NOT EXISTS test_aggregate (id UUID NOT NULL PRIMARY KEY, name VARCHAR(255) NOT NULL)',
        );

        self::ensureKernelShutdown();
    }

    protected function setUp(): void
    {
        self::bootKernel();
        $this->commandBus = self::getContainer()->get(CommandBus::class);
        $this->entityManager = self::entityManager();
        $this->connection = $this->entityManager->getConnection();

        $this->connection->executeStatement('TRUNCATE test_aggregate, messenger_messages');
    }

    public function testASuccessfulCommandCommitsTheWriteAndItsEventTogether(): void
    {
        $id = TestAggregateId::generate();

        $this->commandBus->dispatch(new CreateTestAggregate($id->toString(), 'Stratocaster'));

        self::assertSame(1, $this->countRows('test_aggregate'));
        self::assertSame(1, $this->countRows('messenger_messages', "queue_name = 'async'"));
        self::assertFalse($this->connection->isTransactionActive());

        $events = $this->outboxEvents();
        self::assertCount(1, $events);
        self::assertSame('created', $events[0]->what);
        self::assertSame($id->toString(), $events[0]->aggregateId);
    }

    public function testAFailingHandlerRollsBackTheWriteAndTheEvent(): void
    {
        $id = TestAggregateId::generate();

        try {
            $this->commandBus->dispatch(new CreateTestAggregate($id->toString(), 'Les Paul', failAfterRecording: true));
            self::fail('The handler exception must bubble up.');
        } catch (TestHandlerFailed) {
            // The domain exception reaches the caller, unwrapped.
        }

        self::assertSame(0, $this->countRows('test_aggregate'));
        self::assertSame(0, $this->countRows('messenger_messages'));
        self::assertFalse($this->connection->isTransactionActive());
    }

    public function testAWriteFailingAtCommitRollsBackTheEventAlreadySentToTheOutbox(): void
    {
        $id = TestAggregateId::generate();
        $this->commandBus->dispatch(new CreateTestAggregate($id->toString(), 'SG'));
        $this->entityManager->clear();

        try {
            // Same id: the event reaches the outbox, then the flush violates the primary key.
            $this->commandBus->dispatch(new CreateTestAggregate($id->toString(), 'SG again'));
            self::fail('The flush must fail on the duplicate primary key.');
        } catch (UniqueConstraintViolationException) {
        }

        self::assertSame(1, $this->countRows('test_aggregate'));
        self::assertSame(1, $this->countRows('messenger_messages'), 'Only the first command left an outbox row.');
        self::assertFalse($this->connection->isTransactionActive());
    }

    public function testAnEventThatCannotBeSentRollsBackTheWrite(): void
    {
        // Pins the middleware order: events are sent inside doctrine_transaction, not after its commit.
        try {
            $this->commandBus->dispatch(new CreateTestAggregate(TestAggregateId::generate()->toString(), 'ES-335', unsendableEvent: true));
            self::fail('Sending an unserializable event must fail.');
        } catch (\Throwable $exception) {
            self::assertStringContainsString('Closure', $exception->getMessage());
        }

        self::assertSame(0, $this->countRows('test_aggregate'));
        self::assertSame(0, $this->countRows('messenger_messages'));
        self::assertFalse($this->connection->isTransactionActive());
    }

    public function testEventsOfAnAggregateScheduledForDeletionAreCollected(): void
    {
        $id = TestAggregateId::generate();
        $this->commandBus->dispatch(new CreateTestAggregate($id->toString(), 'Telecaster'));
        $this->entityManager->clear();

        $this->commandBus->dispatch(new RemoveTestAggregate($id->toString()));

        self::assertSame(0, $this->countRows('test_aggregate'));
        $events = $this->outboxEvents();
        self::assertEqualsCanonicalizing(['created', 'removed'], array_map(static fn (TestAggregateEvent $event): string => $event->what, $events));
    }

    public function testACommandWithoutEventSendsNoMessage(): void
    {
        $this->commandBus->dispatch(new DoNothing());

        self::assertSame(0, $this->countRows('messenger_messages'));
    }

    public function testEventsOfALoadedAggregateAreCollectedToo(): void
    {
        $id = TestAggregateId::generate();
        $this->commandBus->dispatch(new CreateTestAggregate($id->toString(), 'Jazz Bass'));
        $this->entityManager->clear();

        $this->commandBus->dispatch(new RenameTestAggregate($id->toString(), 'Precision Bass'));

        $events = $this->outboxEvents();
        self::assertEqualsCanonicalizing(['created', 'renamed'], array_map(static fn (TestAggregateEvent $event): string => $event->what, $events));
        self::assertSame('Precision Bass', $this->connection->fetchOne('SELECT name FROM test_aggregate'));
    }

    private static function entityManager(): EntityManagerInterface
    {
        return self::getContainer()->get('doctrine.orm.entity_manager');
    }

    private function countRows(string $table, string $where = '1 = 1'): int
    {
        $count = $this->connection->fetchOne(\sprintf('SELECT COUNT(*) FROM %s WHERE %s', $table, $where));
        self::assertIsNumeric($count);

        return (int) $count;
    }

    /**
     * @return list<TestAggregateEvent>
     */
    private function outboxEvents(): array
    {
        $transport = self::getContainer()->get('messenger.transport.async');

        $events = [];
        foreach ($transport->get() as $envelope) {
            $message = $envelope->getMessage();
            self::assertInstanceOf(TestAggregateEvent::class, $message);
            $events[] = $message;
            $transport->ack($envelope);
        }

        // The Doctrine transport hands out one message per get(): keep reading until empty.
        return [] === $events ? [] : [...$events, ...$this->outboxEvents()];
    }
}
