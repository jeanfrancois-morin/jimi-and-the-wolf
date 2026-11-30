<?php

declare(strict_types=1);

namespace App\Tests\Unit\Shared\Domain;

use App\Shared\Domain\AggregateId;
use App\Shared\Domain\InvalidAggregateId;
use App\Tests\Unit\Shared\Fixture\OtherSampleId;
use App\Tests\Unit\Shared\Fixture\SampleId;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Uid\UuidV7;

#[CoversClass(AggregateId::class)]
#[CoversClass(InvalidAggregateId::class)]
final class AggregateIdTest extends TestCase
{
    public function testGenerateProducesAUuidV7(): void
    {
        $id = SampleId::generate();

        self::assertInstanceOf(UuidV7::class, Uuid::fromString($id->toString()));
        self::assertSame($id->toString(), (string) $id);
    }

    public function testGeneratedIdsAreUnique(): void
    {
        self::assertFalse(SampleId::generate()->equals(SampleId::generate()));
    }

    public function testFromStringRoundTrips(): void
    {
        $id = SampleId::generate();
        $copy = SampleId::fromString($id->toString());

        self::assertTrue($copy->equals($id));
    }

    public function testIdsOfDifferentAggregatesAreNeverEqual(): void
    {
        $id = SampleId::generate();

        self::assertFalse($id->equals(OtherSampleId::fromString($id->toString())));
    }

    #[TestWith(['not-a-uuid'])]
    #[TestWith([''])]
    #[TestWith(['9b2e1c4a-3f5d-4e8a-9c7b-1a2b3c4d5e6f'])] // v4
    public function testFromStringRejectsAnythingButAUuidV7(string $value): void
    {
        $this->expectException(InvalidAggregateId::class);

        SampleId::fromString($value);
    }
}
