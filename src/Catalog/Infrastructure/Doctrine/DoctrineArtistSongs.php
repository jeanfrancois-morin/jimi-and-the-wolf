<?php

declare(strict_types=1);

namespace App\Catalog\Infrastructure\Doctrine;

use App\Catalog\Domain\Artist\ArtistId;
use App\Catalog\Domain\Artist\ArtistSongs;
use Doctrine\DBAL\Connection;

/**
 * Looks for a song performed by the artist in the database. The foreign key fk_song_performer
 * refuses the deletion as well.
 */
final readonly class DoctrineArtistSongs implements ArtistSongs
{
    public function __construct(private Connection $connection)
    {
    }

    public function hasSongs(ArtistId $artistId): bool
    {
        return false !== $this->connection->fetchOne(
            'SELECT 1 FROM song WHERE performer_id = :artistId LIMIT 1',
            ['artistId' => $artistId->toString()],
        );
    }
}
