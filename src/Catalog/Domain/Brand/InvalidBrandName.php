<?php

declare(strict_types=1);

namespace App\Catalog\Domain\Brand;

/**
 * The name is empty, too long, has a control character, or has no letter nor digit.
 */
final class InvalidBrandName extends \InvalidArgumentException
{
    /** Codes of the exception: the cause, for the message shown under the field. */
    public const int EMPTY = 1;
    public const int TOO_LONG = 2;
    public const int FORBIDDEN_CHARACTER = 3;
    public const int NO_LETTER_OR_DIGIT = 4;

    public static function empty(): self
    {
        return new self('The brand name is empty.', self::EMPTY);
    }

    public static function tooLong(int $maxLength): self
    {
        return new self(\sprintf('The brand name is longer than %d characters.', $maxLength), self::TOO_LONG);
    }

    public static function forbiddenCharacter(): self
    {
        return new self('The brand name contains a control character or is not valid UTF-8.', self::FORBIDDEN_CHARACTER);
    }

    public static function noLetterOrDigit(): self
    {
        return new self('The brand name has no letter nor digit.', self::NO_LETTER_OR_DIGIT);
    }
}
