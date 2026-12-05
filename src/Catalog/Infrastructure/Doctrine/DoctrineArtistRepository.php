<?php

declare(strict_types=1);

namespace App\Catalog\Infrastructure\Doctrine;

use App\Catalog\Domain\Artist\Artist;
use App\Catalog\Domain\Artist\ArtistId;
use App\Catalog\Domain\Artist\ArtistNotFound;
use App\Catalog\Domain\Artist\ArtistRepository;
use Doctrine\ORM\EntityManagerInterface;

final readonly class DoctrineArtistRepository implements ArtistRepository
{
    public function __construct(private EntityManagerInterface $entityManager)
    {
    }

    public function add(Artist $artist): void
    {
        // Persist only: the doctrine_transaction middleware of command.bus flushes and commits.
        $this->entityManager->persist($artist);
    }

    public function get(ArtistId $id): Artist
    {
        return $this->entityManager->find(Artist::class, $id->toString()) ?? throw ArtistNotFound::id($id);
    }

    public function remove(Artist $artist): void
    {
        $this->entityManager->remove($artist);
    }
}
