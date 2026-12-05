<?php

declare(strict_types=1);

namespace App\Catalog\Domain\Model;

/**
 * The years a model was made: a start year, and an end year unless it is still made.
 */
final readonly class ProductionPeriod
{
    /** No model of the catalog is older. */
    public const int FIRST_YEAR = 1850;

    private function __construct(
        private int $startYear,
        private ?int $endYear,
    ) {
    }

    /**
     * @param int $currentYear the latest year allowed, from the clock
     *
     * @throws InvalidProductionPeriod
     */
    public static function fromYears(?int $startYear, ?int $endYear, int $currentYear): self
    {
        if (null === $startYear) {
            throw InvalidProductionPeriod::missingStart();
        }

        if ($startYear < self::FIRST_YEAR || $startYear > $currentYear) {
            throw InvalidProductionPeriod::startOutOfRange($startYear, self::FIRST_YEAR, $currentYear);
        }

        if (null !== $endYear) {
            if ($endYear < self::FIRST_YEAR || $endYear > $currentYear) {
                throw InvalidProductionPeriod::endOutOfRange($endYear, self::FIRST_YEAR, $currentYear);
            }

            if ($endYear < $startYear) {
                throw InvalidProductionPeriod::endBeforeStart($startYear, $endYear);
            }
        }

        return new self($startYear, $endYear);
    }

    /**
     * Rebuilds a period already checked when it was stored.
     */
    public static function restore(int $startYear, ?int $endYear): self
    {
        return new self($startYear, $endYear);
    }

    public function startYear(): int
    {
        return $this->startYear;
    }

    /**
     * Null while the model is still made.
     */
    public function endYear(): ?int
    {
        return $this->endYear;
    }

    public function isOngoing(): bool
    {
        return null === $this->endYear;
    }
}
