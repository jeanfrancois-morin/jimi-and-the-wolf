<?php

declare(strict_types=1);

namespace App\Catalog\Infrastructure\Doctrine;

use App\Catalog\Domain\Song\Song;
use App\Catalog\Domain\Song\SongId;
use App\Catalog\Domain\Song\SongNotFound;
use App\Catalog\Domain\Song\SongRepository;
use Doctrine\ORM\EntityManagerInterface;

final readonly class DoctrineSongRepository implements SongRepository
{
    public function __construct(private EntityManagerInterface $entityManager)
    {
    }

    public function add(Song $song): void
    {
        // Persist only: the doctrine_transaction middleware of command.bus flushes and commits.
        $this->entityManager->persist($song);
    }

    public function get(SongId $id): Song
    {
        return $this->entityManager->find(Song::class, $id->toString()) ?? throw SongNotFound::id($id);
    }

    public function remove(Song $song): void
    {
        $this->entityManager->remove($song);
    }
}
