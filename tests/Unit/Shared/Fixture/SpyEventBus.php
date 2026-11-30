<?php

declare(strict_types=1);

namespace App\Tests\Unit\Shared\Fixture;

use App\Shared\Application\Bus\EventBus;
use App\Shared\Domain\DomainEvent;

final class SpyEventBus implements EventBus
{
    /** @var list<DomainEvent> */
    public array $published = [];

    public function publish(DomainEvent ...$events): void
    {
        foreach ($events as $event) {
            $this->published[] = $event;
        }
    }
}
