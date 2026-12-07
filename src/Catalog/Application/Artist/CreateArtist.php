<?php

declare(strict_types=1);

namespace App\Catalog\Application\Artist;

final readonly class CreateArtist
{
    public function __construct(
        public string $artistId,
        public string $name,
    ) {
    }
}
