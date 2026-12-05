<?php

declare(strict_types=1);

namespace App\Catalog\Domain\Song;

final class SongNotFound extends \DomainException
{
    public static function id(SongId $id): self
    {
        return new self(\sprintf('No song has the id "%s".', $id));
    }
}
