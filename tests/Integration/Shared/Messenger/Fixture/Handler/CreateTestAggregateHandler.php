<?php

declare(strict_types=1);

namespace App\Tests\Integration\Shared\Messenger\Fixture\Handler;

use App\Tests\Integration\Shared\Messenger\Fixture\Command\CreateTestAggregate;
use App\Tests\Integration\Shared\Messenger\Fixture\TestAggregate;
use App\Tests\Integration\Shared\Messenger\Fixture\TestAggregateId;
use App\Tests\Integration\Shared\Messenger\Fixture\TestHandlerFailed;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Clock\ClockInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler(bus: 'command.bus')]
final readonly class CreateTestAggregateHandler
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private ClockInterface $clock,
    ) {
    }

    public function __invoke(CreateTestAggregate $command): void
    {
        // Persist only: doctrine_transaction flushes and commits.
        $id = TestAggregateId::fromString($command->id);
        $this->entityManager->persist($command->unsendableEvent
            ? TestAggregate::createWithUnsendableEvent($id, $command->name, $this->clock->now())
            : TestAggregate::create($id, $command->name, $this->clock->now()));

        if ($command->failAfterRecording) {
            throw new TestHandlerFailed('The handler fails after recording its event.');
        }
    }
}
