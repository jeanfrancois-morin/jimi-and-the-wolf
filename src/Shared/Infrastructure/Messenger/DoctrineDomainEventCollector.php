<?php

declare(strict_types=1);

namespace App\Shared\Infrastructure\Messenger;

use App\Shared\Application\Bus\DomainEventCollector;
use App\Shared\Domain\AggregateRoot;
use App\Shared\Domain\DomainEvent;
use Doctrine\ORM\EntityManagerInterface;

/**
 * Collects the events of every aggregate tracked by Doctrine's UnitOfWork:
 * the identity map (loaded or already flushed aggregates) and the insertions
 * and deletions scheduled but not flushed yet.
 */
final readonly class DoctrineDomainEventCollector implements DomainEventCollector
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {
    }

    public function releaseEvents(): array
    {
        $unitOfWork = $this->entityManager->getUnitOfWork();

        /** @var array<int, AggregateRoot> $aggregates */
        $aggregates = [];
        $track = static function (object $entity) use (&$aggregates): void {
            if ($entity instanceof AggregateRoot) {
                $aggregates[spl_object_id($entity)] = $entity;
            }
        };

        foreach ($unitOfWork->getIdentityMap() as $entities) {
            foreach ($entities as $entity) {
                // An uninitialized lazy object has recorded nothing: touching it would load it.
                if ($unitOfWork->isUninitializedObject($entity)) {
                    continue;
                }
                $track($entity);
            }
        }
        foreach ($unitOfWork->getScheduledEntityInsertions() as $entity) {
            $track($entity);
        }
        foreach ($unitOfWork->getScheduledEntityDeletions() as $entity) {
            $track($entity);
        }

        /** @var list<DomainEvent> $events */
        $events = [];
        foreach ($aggregates as $aggregate) {
            array_push($events, ...$aggregate->releaseEvents());
        }

        return $events;
    }
}
