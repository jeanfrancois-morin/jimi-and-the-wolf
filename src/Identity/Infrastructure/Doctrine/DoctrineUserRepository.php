<?php

declare(strict_types=1);

namespace App\Identity\Infrastructure\Doctrine;

use App\Identity\Domain\User;
use App\Identity\Domain\UserRepository;
use Doctrine\ORM\EntityManagerInterface;

final readonly class DoctrineUserRepository implements UserRepository
{
    public function __construct(private EntityManagerInterface $entityManager)
    {
    }

    public function add(User $user): void
    {
        // Persist only: the doctrine_transaction middleware of command.bus flushes and commits.
        $this->entityManager->persist($user);
    }

    public function findByIdentifier(string $identifier): ?User
    {
        return $this->entityManager->getRepository(User::class)->findOneBy(['identifier' => $identifier]);
    }
}
