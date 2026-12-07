<?php

declare(strict_types=1);

namespace App\Catalog\Domain\Song;

/**
 * The year of a song is out of range.
 */
final class InvalidSongYear extends \InvalidArgumentException
{
    public static function outOfRange(int $year, int $first, int $last): self
    {
        return new self(\sprintf('The year %d is not between %d and %d.', $year, $first, $last));
    }
}
