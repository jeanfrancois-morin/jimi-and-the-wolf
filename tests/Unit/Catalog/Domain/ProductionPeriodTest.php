<?php

declare(strict_types=1);

namespace App\Tests\Unit\Catalog\Domain;

use App\Catalog\Domain\Model\InvalidProductionPeriod;
use App\Catalog\Domain\Model\ProductionPeriod;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(ProductionPeriod::class)]
#[CoversClass(InvalidProductionPeriod::class)]
final class ProductionPeriodTest extends TestCase
{
    public function testAPeriodWithoutEndIsOngoing(): void
    {
        $period = ProductionPeriod::fromYears(1952, null, 2026);

        self::assertSame(1952, $period->startYear());
        self::assertNull($period->endYear());
        self::assertTrue($period->isOngoing());
    }

    public function testAPeriodMayStartAndEndTheSameYear(): void
    {
        $period = ProductionPeriod::fromYears(1958, 1958, 2026);

        self::assertSame(1958, $period->endYear());
        self::assertFalse($period->isOngoing());
    }

    public function testTheBoundsAreAccepted(): void
    {
        $period = ProductionPeriod::fromYears(ProductionPeriod::FIRST_YEAR, 2026, 2026);

        self::assertSame(ProductionPeriod::FIRST_YEAR, $period->startYear());
        self::assertSame(2026, $period->endYear());
    }

    /**
     * @return iterable<string, array{?int, ?int, int}>
     */
    public static function invalidPeriods(): iterable
    {
        yield 'no start' => [null, 1960, InvalidProductionPeriod::MISSING_START];
        yield 'start too early' => [1849, null, InvalidProductionPeriod::START_OUT_OF_RANGE];
        yield 'start in the future' => [2027, null, InvalidProductionPeriod::START_OUT_OF_RANGE];
        yield 'end too early' => [1952, 1849, InvalidProductionPeriod::END_OUT_OF_RANGE];
        yield 'end in the future' => [1952, 2027, InvalidProductionPeriod::END_OUT_OF_RANGE];
        yield 'end before start' => [1960, 1958, InvalidProductionPeriod::END_BEFORE_START];
    }

    #[DataProvider('invalidPeriods')]
    public function testRefusesAnInvalidPeriodAndTellsWhy(?int $start, ?int $end, int $cause): void
    {
        $this->expectException(InvalidProductionPeriod::class);
        $this->expectExceptionCode($cause);

        ProductionPeriod::fromYears($start, $end, 2026);
    }
}
