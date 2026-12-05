<?php

declare(strict_types=1);

namespace App\Catalog\Domain\Model;

/**
 * The production period has no start year, a year out of range, or ends before it starts.
 */
final class InvalidProductionPeriod extends \InvalidArgumentException
{
    /** Codes of the exception: the cause, for the message shown under the field. */
    public const int MISSING_START = 1;
    public const int START_OUT_OF_RANGE = 2;
    public const int END_OUT_OF_RANGE = 3;
    public const int END_BEFORE_START = 4;

    public static function missingStart(): self
    {
        return new self('The production period has no start year.', self::MISSING_START);
    }

    public static function startOutOfRange(int $year, int $first, int $last): self
    {
        return new self(\sprintf('The start year %d is not between %d and %d.', $year, $first, $last), self::START_OUT_OF_RANGE);
    }

    public static function endOutOfRange(int $year, int $first, int $last): self
    {
        return new self(\sprintf('The end year %d is not between %d and %d.', $year, $first, $last), self::END_OUT_OF_RANGE);
    }

    public static function endBeforeStart(int $start, int $end): self
    {
        return new self(\sprintf('The end year %d is before the start year %d.', $end, $start), self::END_BEFORE_START);
    }
}
