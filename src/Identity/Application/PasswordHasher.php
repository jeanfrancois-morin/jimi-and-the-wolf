<?php

declare(strict_types=1);

namespace App\Identity\Application;

/**
 * Hashes a plain password. Implemented in Infrastructure with the "auto" hasher of Symfony.
 */
interface PasswordHasher
{
    public function hash(#[\SensitiveParameter] string $plainPassword): string;
}
