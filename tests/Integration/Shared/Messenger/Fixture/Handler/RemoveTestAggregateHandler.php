<?php

declare(strict_types=1);

namespace App\Tests\Integration\Shared\Messenger\Fixture\Handler;

use App\Tests\Integration\Shared\Messenger\Fixture\Command\RemoveTestAggregate;
use App\Tests\Integration\Shared\Messenger\Fixture\TestAggregate;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Clock\ClockInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler(bus: 'command.bus')]
final readonly class RemoveTestAggregateHandler
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private ClockInterface $clock,
    ) {
    }

    public function __invoke(RemoveTestAggregate $command): void
    {
        $aggregate = $this->entityManager->find(TestAggregate::class, $command->id);
        if (null === $aggregate) {
            throw new \LogicException(\sprintf('Test aggregate "%s" not found.', $command->id));
        }

        // Once removed, the aggregate leaves the identity map: only the scheduled deletions hold it.
        $aggregate->markRemoved($this->clock->now());
        $this->entityManager->remove($aggregate);
    }
}
