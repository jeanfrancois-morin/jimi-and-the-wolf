<?php

declare(strict_types=1);

namespace App\Catalog\Domain\Song;

/**
 * A song played in appearances cannot be deleted (AD-6).
 */
final class SongHasAppearances extends \DomainException
{
    public static function song(SongId $id): self
    {
        return new self(\sprintf('The song "%s" has appearances: it cannot be deleted.', $id));
    }
}
