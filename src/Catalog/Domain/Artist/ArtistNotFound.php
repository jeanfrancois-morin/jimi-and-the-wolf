<?php

declare(strict_types=1);

namespace App\Catalog\Domain\Artist;

final class ArtistNotFound extends \DomainException
{
    public static function id(ArtistId $id): self
    {
        return new self(\sprintf('No artist has the id "%s".', $id));
    }
}
