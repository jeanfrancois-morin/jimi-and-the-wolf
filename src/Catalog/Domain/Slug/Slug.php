<?php

declare(strict_types=1);

namespace App\Catalog\Domain\Slug;

/**
 * The URL segment of a record (AD-10): lower-case ASCII letters and digits, separated by single hyphens.
 */
final readonly class Slug implements \Stringable
{
    /** Length of a slug before its collision suffix ("-2", "-3"…). */
    public const int MAX_BASE_LENGTH = 150;

    private const string PATTERN = '/^[a-z0-9]+(?:-[a-z0-9]+)*$/';

    private function __construct(private string $value)
    {
    }

    /**
     * @throws \InvalidArgumentException when the value is not a well-formed slug
     */
    public static function fromString(string $value): self
    {
        if (1 !== preg_match(self::PATTERN, $value)) {
            throw new \InvalidArgumentException(\sprintf('"%s" is not a slug.', $value));
        }

        return new self($value);
    }

    /**
     * Transliterates a name to ASCII ("Höfner" → "hofner", "Straße" → "strasse"), then cuts it
     * to MAX_BASE_LENGTH characters.
     *
     * @throws UnsluggableText when the text has no letter nor digit once transliterated
     */
    public static function fromText(string $text): self
    {
        $transliterator = \Transliterator::create('Any-Latin; Latin-ASCII; Lower()');
        if (null === $transliterator) {
            throw new \LogicException('The ICU transliterator is not available.');
        }

        $ascii = $transliterator->transliterate($text);
        if (false === $ascii) {
            throw UnsluggableText::text($text);
        }

        $slug = trim((string) preg_replace('/[^a-z0-9]+/', '-', strtolower($ascii)), '-');
        $slug = rtrim(substr($slug, 0, self::MAX_BASE_LENGTH), '-');

        if ('' === $slug) {
            throw UnsluggableText::text($text);
        }

        return new self($slug);
    }

    /**
     * Returns the slug followed by "-{number}", used on a collision.
     */
    public function withSuffix(int $number): self
    {
        if ($number < 2) {
            throw new \InvalidArgumentException('A collision suffix starts at 2.');
        }

        return new self($this->value.'-'.$number);
    }

    public function equals(self $other): bool
    {
        return $this->value === $other->value;
    }

    public function toString(): string
    {
        return $this->value;
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
