<?php

declare(strict_types=1);

namespace App\Tests\Unit\Catalog\Fixture;

use App\Catalog\Application\Editorial\EditorialWorkflow;
use App\Catalog\Domain\Editorial\Publishable;
use Psr\Clock\ClockInterface;

/**
 * Applies the transitions on the record directly, as the marking store does.
 */
final readonly class DomainEditorialWorkflow implements EditorialWorkflow
{
    public function __construct(private ClockInterface $clock)
    {
    }

    public function publish(Publishable $subject): void
    {
        $subject->publish($this->clock->now());
    }

    public function unpublish(Publishable $subject): void
    {
        $subject->unpublish();
    }
}
