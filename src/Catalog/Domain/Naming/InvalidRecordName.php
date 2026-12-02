<?php

declare(strict_types=1);

namespace App\Catalog\Domain\Naming;

/**
 * The name of a record (brand, model…) is empty, too long, has a control character,
 * or has no letter nor digit.
 */
final class InvalidRecordName extends \InvalidArgumentException
{
    /** Codes of the exception: the cause, for the message shown under the field. */
    public const int EMPTY = 1;
    public const int TOO_LONG = 2;
    public const int FORBIDDEN_CHARACTER = 3;
    public const int NO_LETTER_OR_DIGIT = 4;

    public static function empty(): self
    {
        return new self('The name is empty.', self::EMPTY);
    }

    public static function tooLong(int $maxLength): self
    {
        return new self(\sprintf('The name is longer than %d characters.', $maxLength), self::TOO_LONG);
    }

    public static function forbiddenCharacter(): self
    {
        return new self('The name contains a control character or is not valid UTF-8.', self::FORBIDDEN_CHARACTER);
    }

    public static function noLetterOrDigit(): self
    {
        return new self('The name has no letter nor digit.', self::NO_LETTER_OR_DIGIT);
    }
}
