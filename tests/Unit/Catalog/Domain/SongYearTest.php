<?php

declare(strict_types=1);

namespace App\Tests\Unit\Catalog\Domain;

use App\Catalog\Domain\Song\InvalidSongYear;
use App\Catalog\Domain\Song\SongYear;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;

#[CoversClass(SongYear::class)]
#[CoversClass(InvalidSongYear::class)]
final class SongYearTest extends TestCase
{
    public function testTheBoundsAreAccepted(): void
    {
        self::assertSame(SongYear::FIRST_YEAR, SongYear::fromInt(1850, 2026)->toInt());
        self::assertSame(2026, SongYear::fromInt(2026, 2026)->toInt());
    }

    public function testNoYearIsNull(): void
    {
        self::assertNull(SongYear::fromNullable(null, 2026));
        self::assertSame(1968, SongYear::fromNullable(1968, 2026)?->toInt());
    }

    #[TestWith([1849])]
    #[TestWith([2027])]
    public function testAYearOutOfRangeIsRefused(int $year): void
    {
        $this->expectException(InvalidSongYear::class);

        SongYear::fromInt($year, 2026);
    }
}
