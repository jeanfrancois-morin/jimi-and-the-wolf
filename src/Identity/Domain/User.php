<?php

declare(strict_types=1);

namespace App\Identity\Domain;

use App\Shared\Domain\AggregateRoot;

/**
 * A person who signs in to the back-office. It has no link with Artist (AD-7).
 */
class User extends AggregateRoot
{
    public const int IDENTIFIER_MAX_LENGTH = 180;

    private function __construct(
        private string $id,
        private string $identifier,
        private string $passwordHash,
        private Role $role,
        private \DateTimeImmutable $registeredAt,
    ) {
    }

    /**
     * @param string $identifier   chosen by the person who creates the account; stored in lower case
     * @param string $passwordHash already hashed: the domain never sees a plain password
     *
     * @throws InvalidIdentifier
     */
    public static function registerAuthor(
        UserId $id,
        string $identifier,
        string $passwordHash,
        \DateTimeImmutable $now,
    ): self {
        return new self($id->toString(), self::normalizeIdentifier($identifier), $passwordHash, Role::Author, $now);
    }

    /**
     * Returns the identifier as stored: case-insensitive, so in lower case.
     *
     * @throws InvalidIdentifier when it is empty, contains a whitespace or is too long
     */
    public static function normalizeIdentifier(string $identifier): string
    {
        if ('' === $identifier) {
            throw InvalidIdentifier::empty();
        }

        // Whitespace, control and format characters (NUL, zero-width look-alikes) are refused.
        // preg_match() returns false on invalid UTF-8: refused as well.
        if (0 !== preg_match('/[\s\p{Z}\p{C}]/u', $identifier)) {
            throw InvalidIdentifier::containsWhitespace($identifier);
        }

        $normalized = mb_strtolower($identifier, 'UTF-8');
        if (mb_strlen($normalized, 'UTF-8') > self::IDENTIFIER_MAX_LENGTH) {
            throw InvalidIdentifier::tooLong(self::IDENTIFIER_MAX_LENGTH);
        }

        return $normalized;
    }

    public function id(): UserId
    {
        return UserId::fromString($this->id);
    }

    public function identifier(): string
    {
        return $this->identifier;
    }

    public function passwordHash(): string
    {
        return $this->passwordHash;
    }

    public function role(): Role
    {
        return $this->role;
    }

    public function registeredAt(): \DateTimeImmutable
    {
        return $this->registeredAt;
    }
}
