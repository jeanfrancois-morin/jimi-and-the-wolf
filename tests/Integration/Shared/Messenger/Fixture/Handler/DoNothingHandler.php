<?php

declare(strict_types=1);

namespace App\Tests\Integration\Shared\Messenger\Fixture\Handler;

use App\Tests\Integration\Shared\Messenger\Fixture\Command\DoNothing;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler(bus: 'command.bus')]
final readonly class DoNothingHandler
{
    public function __invoke(DoNothing $command): void
    {
    }
}
