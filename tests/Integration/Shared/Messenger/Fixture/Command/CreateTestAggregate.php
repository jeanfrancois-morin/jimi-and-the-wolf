<?php

declare(strict_types=1);

namespace App\Tests\Integration\Shared\Messenger\Fixture\Command;

final readonly class CreateTestAggregate
{
    public function __construct(
        public string $id,
        public string $name,
        public bool $failAfterRecording = false,
        public bool $unsendableEvent = false,
    ) {
    }
}
