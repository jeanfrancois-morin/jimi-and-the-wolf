<?php

declare(strict_types=1);

namespace App\Identity\Domain;

/**
 * Roles of a user. "Author" is the only one in v1 (AD-7).
 *
 * The code never tests a role: access decisions go through isGranted() and a voter.
 */
enum Role: string
{
    case Author = 'ROLE_AUTHOR';
}
