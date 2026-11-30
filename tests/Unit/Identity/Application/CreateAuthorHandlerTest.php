<?php

declare(strict_types=1);

namespace App\Tests\Unit\Identity\Application;

use App\Identity\Application\CreateAuthor;
use App\Identity\Application\CreateAuthorHandler;
use App\Identity\Application\PasswordTooShort;
use App\Identity\Domain\IdentifierAlreadyTaken;
use App\Identity\Domain\InvalidIdentifier;
use App\Identity\Domain\UserId;
use App\Tests\Unit\Identity\Fixture\FakePasswordHasher;
use App\Tests\Unit\Identity\Fixture\InMemoryUserRepository;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Clock\MockClock;

#[CoversClass(CreateAuthorHandler::class)]
#[CoversClass(CreateAuthor::class)]
#[CoversClass(PasswordTooShort::class)]
#[CoversClass(IdentifierAlreadyTaken::class)]
final class CreateAuthorHandlerTest extends TestCase
{
    private InMemoryUserRepository $users;
    private MockClock $clock;
    private CreateAuthorHandler $handler;

    protected function setUp(): void
    {
        $this->users = new InMemoryUserRepository();
        $this->clock = new MockClock('2026-11-30 10:00:00', 'UTC');
        $this->handler = new CreateAuthorHandler($this->users, new FakePasswordHasher(), $this->clock);
    }

    public function testCreatesAnAuthorWithAHashedPassword(): void
    {
        $id = UserId::generate();

        ($this->handler)(new CreateAuthor($id->toString(), 'Jef', 'correct horse battery'));

        $user = $this->users->findByIdentifier('jef');
        self::assertNotNull($user);
        self::assertTrue($id->equals($user->id()));
        self::assertSame('hashed:'.strrev('correct horse battery'), $user->passwordHash());
        self::assertEquals($this->clock->now(), $user->registeredAt());
    }

    public function testRefusesAnIdentifierAlreadyTakenWhateverItsCase(): void
    {
        ($this->handler)(new CreateAuthor(UserId::generate()->toString(), 'jef', 'correct horse battery'));

        $this->expectException(IdentifierAlreadyTaken::class);

        try {
            ($this->handler)(new CreateAuthor(UserId::generate()->toString(), 'JEF', 'another long password'));
        } finally {
            self::assertCount(1, $this->users->all());
        }
    }

    public function testRefusesAnInvalidIdentifier(): void
    {
        $this->expectException(InvalidIdentifier::class);

        try {
            ($this->handler)(new CreateAuthor(UserId::generate()->toString(), 'jef wolf', 'correct horse battery'));
        } finally {
            self::assertSame([], $this->users->all());
        }
    }

    public function testRefusesAPasswordShorterThanTwelveCharacters(): void
    {
        $this->expectException(PasswordTooShort::class);

        try {
            ($this->handler)(new CreateAuthor(UserId::generate()->toString(), 'jef', 'elevenchars'));
        } finally {
            self::assertSame([], $this->users->all());
        }
    }

    public function testAcceptsAPasswordOfExactlyTwelveCharacters(): void
    {
        ($this->handler)(new CreateAuthor(UserId::generate()->toString(), 'jef', 'twelve chars'));

        self::assertCount(1, $this->users->all());
    }
}
