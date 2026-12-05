<?php

declare(strict_types=1);

namespace App\Catalog\Infrastructure\Admin;

/**
 * A command of the back-office was refused by the domain; the message is the translated reason.
 *
 * @internal thrown by CommandCrudController::deleteEntity() and updateEntity(), caught by its delete() and edit()
 */
final class CommandRefused extends \RuntimeException
{
    public function __construct(string $translatedReason, \Throwable $previous)
    {
        parent::__construct($translatedReason, 0, $previous);
    }
}
