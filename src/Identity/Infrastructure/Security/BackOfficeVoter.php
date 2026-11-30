<?php

declare(strict_types=1);

namespace App\Identity\Infrastructure\Security;

use App\Identity\Domain\Permission;
use App\Identity\Domain\Role;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Vote;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

/**
 * Grants the back-office (and the preview) to authors. The only place, with the firewall,
 * where a role is read (AD-7).
 *
 * @extends Voter<string, mixed>
 */
final class BackOfficeVoter extends Voter
{
    protected function supports(string $attribute, mixed $subject): bool
    {
        return Permission::BACK_OFFICE === $attribute;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token, ?Vote $vote = null): bool
    {
        return $token->getUser() instanceof SecurityUser
            && \in_array(Role::Author->value, $token->getRoleNames(), true);
    }
}
