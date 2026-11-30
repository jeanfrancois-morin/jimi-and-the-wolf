<?php

declare(strict_types=1);

namespace App\Identity\Domain;

interface UserRepository
{
    /**
     * Adds a new user. The command bus transaction writes it.
     */
    public function add(User $user): void;

    /**
     * @param string $identifier a normalized identifier (User::normalizeIdentifier())
     */
    public function findByIdentifier(string $identifier): ?User;
}
