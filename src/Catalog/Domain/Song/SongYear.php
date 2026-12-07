<?php

declare(strict_types=1);

namespace App\Catalog\Domain\Song;

/**
 * The year of a song: between FIRST_YEAR and the current year, given by the clock.
 */
final readonly class SongYear
{
    /** No song of the catalog is older. */
    public const int FIRST_YEAR = 1850;

    private function __construct(private int $value)
    {
    }

    /**
     * @param int $currentYear the latest year allowed, from the clock
     *
     * @throws InvalidSongYear
     */
    public static function fromInt(int $year, int $currentYear): self
    {
        if ($year < self::FIRST_YEAR || $year > $currentYear) {
            throw InvalidSongYear::outOfRange($year, self::FIRST_YEAR, $currentYear);
        }

        return new self($year);
    }

    /**
     * Null when no year is given.
     *
     * @param int $currentYear the latest year allowed, from the clock
     *
     * @throws InvalidSongYear
     */
    public static function fromNullable(?int $year, int $currentYear): ?self
    {
        return null === $year ? null : self::fromInt($year, $currentYear);
    }

    public function toInt(): int
    {
        return $this->value;
    }
}
