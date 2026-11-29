<?php

declare(strict_types=1);

namespace App\Tests\Unit\Shared\Fixture;

use App\Shared\Domain\AggregateRoot;

final class SampleAggregate extends AggregateRoot
{
    public function happen(string $label): void
    {
        $this->recordThat(new SampleEvent($label));
    }
}
