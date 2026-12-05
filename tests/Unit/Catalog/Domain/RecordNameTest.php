<?php

declare(strict_types=1);

namespace App\Tests\Unit\Catalog\Domain;

use App\Catalog\Domain\Naming\InvalidRecordName;
use App\Catalog\Domain\Naming\RecordName;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(RecordName::class)]
#[CoversClass(InvalidRecordName::class)]
final class RecordNameTest extends TestCase
{
    public function testTheNameIsTrimmedAndItsSpacesReduced(): void
    {
        self::assertSame('Music Man', RecordName::normalize("  Music \t \u{A0} Man  "));
    }

    /**
     * @return iterable<string, array{string, int}>
     */
    public static function invalidNames(): iterable
    {
        yield 'empty' => ['', InvalidRecordName::EMPTY];
        yield 'spaces only' => ['   ', InvalidRecordName::EMPTY];
        yield 'too long' => [str_repeat('a', RecordName::MAX_LENGTH + 1), InvalidRecordName::TOO_LONG];
        yield 'no letter nor digit' => ['!!!', InvalidRecordName::NO_LETTER_OR_DIGIT];
        yield 'control character' => ["Fen\u{0000}der", InvalidRecordName::FORBIDDEN_CHARACTER];
        yield 'zero-width character' => ["Fen\u{200B}der", InvalidRecordName::FORBIDDEN_CHARACTER];
        yield 'invalid UTF-8' => ["Fen\xC3der", InvalidRecordName::FORBIDDEN_CHARACTER];
    }

    #[DataProvider('invalidNames')]
    public function testRefusesAnInvalidNameAndTellsWhy(string $name, int $cause): void
    {
        $this->expectException(InvalidRecordName::class);
        $this->expectExceptionCode($cause);

        RecordName::normalize($name);
    }

    public function testANameOf150CharactersIsAccepted(): void
    {
        self::assertSame(str_repeat('é', 150), RecordName::normalize(str_repeat('é', 150)));
    }
}
