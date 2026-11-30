<?php

declare(strict_types=1);

namespace App\Identity\Application;

/**
 * Creates an author account. The plain password is hashed by the handler, and goes no further.
 */
final readonly class CreateAuthor
{
    public function __construct(
        public string $userId,
        public string $identifier,
        #[\SensitiveParameter]
        public string $plainPassword,
    ) {
    }
}
