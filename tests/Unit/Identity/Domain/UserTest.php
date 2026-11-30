<?php

declare(strict_types=1);

namespace App\Tests\Unit\Identity\Domain;

use App\Identity\Domain\InvalidIdentifier;
use App\Identity\Domain\User;
use App\Identity\Domain\UserId;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(User::class)]
#[CoversClass(InvalidIdentifier::class)]
final class UserTest extends TestCase
{
    public function testAnAuthorIsRegisteredWithItsChosenIdentifierInLowerCase(): void
    {
        $id = UserId::generate();
        $now = new \DateTimeImmutable('2026-11-30 10:00:00', new \DateTimeZone('UTC'));

        $user = User::registerAuthor($id, 'Jef.Wolf@Example.org', 'hash', $now);

        self::assertTrue($id->equals($user->id()));
        self::assertSame('jef.wolf@example.org', $user->identifier());
        self::assertSame('hash', $user->passwordHash());
        self::assertSame($now, $user->registeredAt());
    }

    public function testAnIdentifierOfMaximumLengthIsAccepted(): void
    {
        $identifier = str_repeat('é', User::IDENTIFIER_MAX_LENGTH);

        self::assertSame($identifier, User::normalizeIdentifier($identifier));
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function invalidIdentifiers(): iterable
    {
        yield 'empty' => [''];
        yield 'space' => ['jef wolf'];
        yield 'leading space' => [' jef'];
        yield 'tab' => ["jef\twolf"];
        yield 'no-break space' => ["jef\u{00A0}wolf"];
        yield 'too long' => [str_repeat('a', User::IDENTIFIER_MAX_LENGTH + 1)];
        yield 'invalid UTF-8' => ["jef\xFF"];
        yield 'NUL byte' => ["jef\0"];
        yield 'zero-width space' => ["j\u{200B}ef"];
        yield 'control character' => ["jef\u{0007}"];
    }

    #[DataProvider('invalidIdentifiers')]
    public function testAnInvalidIdentifierIsRefused(string $identifier): void
    {
        $this->expectException(InvalidIdentifier::class);

        User::registerAuthor(UserId::generate(), $identifier, 'hash', new \DateTimeImmutable());
    }
}
