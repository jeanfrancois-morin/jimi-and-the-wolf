<?php

declare(strict_types=1);

namespace App\Catalog\Domain\Naming;

/**
 * The rules shared by the names of the records typed by the author (brand, model…).
 */
final class RecordName
{
    public const int MAX_LENGTH = 150;

    private function __construct()
    {
    }

    /**
     * Trims the name and reduces its inner spaces to one.
     *
     * @throws InvalidRecordName
     */
    public static function normalize(string $name): string
    {
        // preg_* return null or false on invalid UTF-8: refused as well.
        $collapsed = preg_replace('/[\s\p{Z}]+/u', ' ', $name);
        if (null === $collapsed) {
            throw InvalidRecordName::forbiddenCharacter();
        }

        $normalized = trim($collapsed);
        if ('' === $normalized) {
            throw InvalidRecordName::empty();
        }

        if (0 !== preg_match('/\p{C}/u', $normalized)) {
            throw InvalidRecordName::forbiddenCharacter();
        }

        if (mb_strlen($normalized, 'UTF-8') > self::MAX_LENGTH) {
            throw InvalidRecordName::tooLong(self::MAX_LENGTH);
        }

        if (1 !== preg_match('/[\p{L}\p{N}]/u', $normalized)) {
            throw InvalidRecordName::noLetterOrDigit();
        }

        return $normalized;
    }
}
