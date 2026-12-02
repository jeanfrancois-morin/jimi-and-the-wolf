<?php

declare(strict_types=1);

namespace App\Catalog\Domain\Editorial;

/**
 * The transition does not leave the current status (publishing a published record…).
 */
final class TransitionNotAllowed extends \DomainException
{
    public static function from(EditorialStatus $status, string $transition): self
    {
        return new self(\sprintf('The transition "%s" is not allowed from "%s".', $transition, $status->value));
    }
}
