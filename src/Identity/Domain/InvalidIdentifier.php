<?php

declare(strict_types=1);

namespace App\Identity\Domain;

/**
 * The login identifier is empty, contains a whitespace or is too long.
 */
final class InvalidIdentifier extends \InvalidArgumentException
{
    public static function empty(): self
    {
        return new self('The identifier is empty.');
    }

    public static function containsWhitespace(string $identifier): self
    {
        return new self(\sprintf('The identifier "%s" contains a whitespace.', $identifier));
    }

    public static function tooLong(int $maxLength): self
    {
        return new self(\sprintf('The identifier is longer than %d characters.', $maxLength));
    }
}
