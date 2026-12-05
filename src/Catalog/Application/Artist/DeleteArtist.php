<?php

declare(strict_types=1);

namespace App\Catalog\Application\Artist;

final readonly class DeleteArtist
{
    public function __construct(public string $artistId)
    {
    }
}
