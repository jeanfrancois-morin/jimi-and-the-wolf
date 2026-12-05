<?php

declare(strict_types=1);

namespace App\Catalog\Application\Song;

final readonly class DeleteSong
{
    public function __construct(public string $songId)
    {
    }
}
