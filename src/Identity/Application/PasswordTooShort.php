<?php

declare(strict_types=1);

namespace App\Identity\Application;

final class PasswordTooShort extends \InvalidArgumentException
{
    public static function minimum(int $minLength): self
    {
        return new self(\sprintf('The password must contain at least %d characters.', $minLength));
    }
}
