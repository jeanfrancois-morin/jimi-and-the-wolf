<?php

declare(strict_types=1);

namespace App\Tests\Unit\Catalog\Domain;

use App\Catalog\Domain\Slug\Slug;
use App\Catalog\Domain\Slug\UnsluggableText;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(Slug::class)]
#[CoversClass(UnsluggableText::class)]
final class SlugTest extends TestCase
{
    /**
     * @return iterable<string, array{string, string}>
     */
    public static function names(): iterable
    {
        yield 'plain' => ['Fender', 'fender'];
        yield 'umlaut' => ['Höfner', 'hofner'];
        yield 'eszett' => ['Straße', 'strasse'];
        yield 'ligature' => ['Æsir', 'aesir'];
        yield 'punctuation and spaces' => ['  Gretsch & Co.  ', 'gretsch-co'];
        yield 'digits' => ['Music Man 1974', 'music-man-1974'];
        yield 'accents' => ['Éléphant Électrique', 'elephant-electrique'];
        yield 'non-latin script' => ['ヤマハ', 'yamaha'];
    }

    #[DataProvider('names')]
    public function testTransliteratesANameToLowerCaseAscii(string $name, string $expected): void
    {
        self::assertSame($expected, Slug::fromText($name)->toString());
    }

    public function testCutsALongSlugWithoutATrailingHyphen(): void
    {
        // 149 letters then a space: the cut at 150 would end on a hyphen.
        $slug = Slug::fromText(str_repeat('a', 149).' bcd');

        self::assertSame(str_repeat('a', 149), $slug->toString());
    }

    public function testATransliterationThatLengthensTheNameIsCutTo150Characters(): void
    {
        $slug = Slug::fromText(str_repeat('ß', 150));

        self::assertSame(Slug::MAX_BASE_LENGTH, \strlen($slug->toString()));
        self::assertSame(Slug::MAX_BASE_LENGTH + 2, \strlen($slug->withSuffix(2)->toString()));
    }

    public function testRefusesATextWithoutLetterNorDigit(): void
    {
        $this->expectException(UnsluggableText::class);

        Slug::fromText('!!! — ???');
    }

    public function testAddsACollisionSuffix(): void
    {
        self::assertSame('fender-3', Slug::fromText('Fender')->withSuffix(3)->toString());
    }

    public function testASuffixStartsAtTwo(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        Slug::fromText('Fender')->withSuffix(1);
    }

    public function testRefusesAMalformedValue(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        Slug::fromString('Fender--Guitars');
    }
}
