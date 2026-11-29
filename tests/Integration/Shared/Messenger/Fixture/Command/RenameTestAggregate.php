<?php

declare(strict_types=1);

namespace App\Tests\Integration\Shared\Messenger\Fixture\Command;

final readonly class RenameTestAggregate
{
    public function __construct(
        public string $id,
        public string $name,
    ) {
    }
}
