<?php

declare(strict_types=1);

namespace App\Tests\Unit\Identity\Fixture;

use App\Identity\Application\PasswordHasher;

final class FakePasswordHasher implements PasswordHasher
{
    public function hash(#[\SensitiveParameter] string $plainPassword): string
    {
        return 'hashed:'.strrev($plainPassword);
    }
}
