<?php

declare(strict_types=1);

namespace App\Tests\Unit\Identity\Fixture;

use App\Identity\Domain\User;
use App\Identity\Domain\UserRepository;

final class InMemoryUserRepository implements UserRepository
{
    /** @var array<string, User> indexed by identifier */
    private array $users = [];

    public function add(User $user): void
    {
        $this->users[$user->identifier()] = $user;
    }

    public function findByIdentifier(string $identifier): ?User
    {
        return $this->users[$identifier] ?? null;
    }

    /**
     * @return list<User>
     */
    public function all(): array
    {
        return array_values($this->users);
    }
}
