<?php

declare(strict_types=1);

namespace App\Catalog\Infrastructure\Workflow;

use App\Catalog\Domain\Editorial\EditorialStatus;
use App\Catalog\Domain\Editorial\Publishable;
use Psr\Clock\ClockInterface;
use Symfony\Component\Workflow\Marking;
use Symfony\Component\Workflow\MarkingStore\MarkingStoreInterface;

/**
 * Reads the status of a record, and writes it through the record itself (AD-8): the record
 * has no setter, and keeps its invariants (firstPublishedAt is never cleared).
 */
final readonly class EditorialStatusMarkingStore implements MarkingStoreInterface
{
    public function __construct(private ClockInterface $clock)
    {
    }

    public function getMarking(object $subject): Marking
    {
        return new Marking([self::publishable($subject)->editorialStatus()->value => 1]);
    }

    /**
     * @param array<array-key, mixed> $context
     */
    public function setMarking(object $subject, Marking $marking, array $context = []): void
    {
        $subject = self::publishable($subject);
        $places = array_keys($marking->getPlaces());
        if (1 !== \count($places)) {
            throw new \LogicException('An editorial status is exactly one place.');
        }

        // A place unknown to EditorialStatus (a future moderation place) fails loudly here.
        $target = EditorialStatus::from((string) $places[0]);

        if ($target === $subject->editorialStatus()) {
            return;
        }

        if (EditorialStatus::Published === $target) {
            $subject->publish($this->clock->now());
        } else {
            $subject->unpublish();
        }
    }

    private static function publishable(object $subject): Publishable
    {
        if (!$subject instanceof Publishable) {
            throw new \InvalidArgumentException(\sprintf('"%s" has no editorial status.', $subject::class));
        }

        return $subject;
    }
}
