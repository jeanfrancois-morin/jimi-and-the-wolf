<?php

declare(strict_types=1);

namespace App\Identity\Application;

use App\Identity\Domain\IdentifierAlreadyTaken;
use App\Identity\Domain\InvalidIdentifier;
use App\Identity\Domain\User;
use App\Identity\Domain\UserId;
use App\Identity\Domain\UserRepository;
use Psr\Clock\ClockInterface;

/**
 * Registered on command.bus in config/services.yaml: Application/ stays framework-free.
 */
final readonly class CreateAuthorHandler
{
    public const int PASSWORD_MIN_LENGTH = 12;

    public function __construct(
        private UserRepository $users,
        private PasswordHasher $passwordHasher,
        private ClockInterface $clock,
    ) {
    }

    /**
     * @throws InvalidIdentifier
     * @throws IdentifierAlreadyTaken
     * @throws PasswordTooShort
     */
    public function __invoke(CreateAuthor $command): void
    {
        $identifier = User::normalizeIdentifier($command->identifier);

        if (mb_strlen($command->plainPassword, 'UTF-8') < self::PASSWORD_MIN_LENGTH) {
            throw PasswordTooShort::minimum(self::PASSWORD_MIN_LENGTH);
        }

        if (null !== $this->users->findByIdentifier($identifier)) {
            throw IdentifierAlreadyTaken::identifier($identifier);
        }

        $this->users->add(User::registerAuthor(
            UserId::fromString($command->userId),
            $identifier,
            $this->passwordHasher->hash($command->plainPassword),
            $this->clock->now(),
        ));
    }
}
