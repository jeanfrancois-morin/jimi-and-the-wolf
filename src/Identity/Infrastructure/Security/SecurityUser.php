<?php

declare(strict_types=1);

namespace App\Identity\Infrastructure\Security;

use App\Identity\Domain\User;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;

/**
 * Adapter of the domain User for Symfony Security: the domain stays framework-free (AD-2).
 */
final readonly class SecurityUser implements UserInterface, PasswordAuthenticatedUserInterface
{
    /**
     * @param non-empty-string $identifier
     * @param list<string>     $roles
     */
    private function __construct(
        private string $identifier,
        private string $passwordHash,
        private array $roles,
    ) {
    }

    public static function fromUser(User $user): self
    {
        $identifier = $user->identifier();
        if ('' === $identifier) {
            throw new \LogicException('A stored user always has an identifier.');
        }

        return new self($identifier, $user->passwordHash(), [$user->role()->value]);
    }

    public function getUserIdentifier(): string
    {
        return $this->identifier;
    }

    public function getPassword(): string
    {
        return $this->passwordHash;
    }

    /**
     * Read by the firewall and BackOfficeVoter only: the code never tests a role.
     *
     * @return list<string>
     */
    public function getRoles(): array
    {
        return $this->roles;
    }

    /**
     * The serialized session keeps no password hash; a change of hash is still detected
     * on refresh, through the hash of the hash (Symfony's default behavior).
     *
     * @return array<string, mixed>
     */
    public function __serialize(): array
    {
        $data = (array) $this;
        $data["\0".self::class."\0passwordHash"] = hash('crc32c', $this->passwordHash);

        return $data;
    }
}
