<?php

declare(strict_types=1);

namespace App\Shared\Application\Bus;

/**
 * Runs a use case command synchronously, in one database transaction (AD-14).
 *
 * The domain events recorded during the command are stored in the outbox
 * within the same transaction. Any exception thrown by the handler is rethrown
 * as is, after the rollback.
 */
interface CommandBus
{
    public function dispatch(object $command): void;
}
