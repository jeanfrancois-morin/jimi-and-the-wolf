<?php

declare(strict_types=1);

namespace App\Tests\Integration\Identity;

use App\Identity\Domain\User;
use App\Identity\Domain\UserRepository;
use App\Identity\Infrastructure\Doctrine\DoctrineUserRepository;
use App\Identity\Infrastructure\Security\SecurityUser;
use App\Identity\Infrastructure\Security\SymfonyPasswordHasher;
use App\Identity\UI\Console\CreateAuthorCommand;
use Doctrine\DBAL\Connection;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Bundle\FrameworkBundle\Console\Application;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Tester\CommandTester;
use Symfony\Component\PasswordHasher\Hasher\PasswordHasherFactoryInterface;

/**
 * app:author:create against the test database (run the migrations on app_test first).
 */
#[CoversClass(CreateAuthorCommand::class)]
#[CoversClass(DoctrineUserRepository::class)]
#[CoversClass(SymfonyPasswordHasher::class)]
final class CreateAuthorCommandTest extends KernelTestCase
{
    private const string PASSWORD = 'correct horse battery';

    private CommandTester $tester;

    protected function setUp(): void
    {
        $kernel = self::bootKernel();
        self::getContainer()->get(Connection::class)->executeStatement('TRUNCATE app_user');

        $this->tester = new CommandTester(new Application($kernel)->find('app:author:create'));
    }

    public function testCreatesAnAuthorWithTheIdentifierTypedAtThePrompt(): void
    {
        $this->tester->setInputs(['Jef', self::PASSWORD, self::PASSWORD]);

        $exitCode = $this->tester->execute([]);

        self::assertSame(Command::SUCCESS, $exitCode, $this->tester->getDisplay());
        self::assertStringContainsString('« jef »', $this->tester->getDisplay());

        $user = $this->findUser('jef');
        self::assertNotNull($user);
        self::assertNotSame(self::PASSWORD, $user->passwordHash());
        self::assertTrue(self::getContainer()->get(PasswordHasherFactoryInterface::class)
            ->getPasswordHasher(SecurityUser::class)
            ->verify($user->passwordHash(), self::PASSWORD));
    }

    public function testTakesTheIdentifierAsAnArgument(): void
    {
        $this->tester->setInputs([self::PASSWORD, self::PASSWORD]);

        $exitCode = $this->tester->execute(['identifier' => 'wolf']);

        self::assertSame(Command::SUCCESS, $exitCode, $this->tester->getDisplay());
        self::assertNotNull($this->findUser('wolf'));
    }

    public function testKeepsTheSpacesAroundThePassword(): void
    {
        $password = '  correct horse battery  ';
        $this->tester->setInputs(['jef', $password, $password]);

        $exitCode = $this->tester->execute([]);

        self::assertSame(Command::SUCCESS, $exitCode, $this->tester->getDisplay());
        $user = $this->findUser('jef');
        self::assertNotNull($user);
        $hasher = self::getContainer()->get(PasswordHasherFactoryInterface::class)->getPasswordHasher(SecurityUser::class);
        self::assertTrue($hasher->verify($user->passwordHash(), $password));
        self::assertFalse($hasher->verify($user->passwordHash(), trim($password)));
    }

    /**
     * @return iterable<string, array{list<string>, string}>
     */
    public static function refusals(): iterable
    {
        yield 'empty identifier' => [['', self::PASSWORD, self::PASSWORD], 'Identifiant refusé'];
        yield 'identifier with a space' => [['jef wolf', self::PASSWORD, self::PASSWORD], 'Identifiant refusé'];
        yield 'password too short' => [['jef', 'elevenchars', 'elevenchars'], 'Mot de passe trop court'];
        yield 'different confirmation' => [['jef', self::PASSWORD, self::PASSWORD.'x'], 'Les deux mots de passe sont différents'];
    }

    /**
     * @param list<string> $inputs
     */
    #[DataProvider('refusals')]
    public function testCreatesNothingWhenTheInputIsRefused(array $inputs, string $message): void
    {
        $this->tester->setInputs($inputs);

        $exitCode = $this->tester->execute([]);

        self::assertNotSame(Command::SUCCESS, $exitCode);
        self::assertStringContainsString($message, $this->normalizedDisplay());
        self::assertSame(0, $this->countUsers());
    }

    public function testRefusesAnIdentifierAlreadyTaken(): void
    {
        $this->tester->setInputs(['jef', self::PASSWORD, self::PASSWORD]);
        $this->tester->execute([]);

        $this->tester->setInputs(['JEF', self::PASSWORD, self::PASSWORD]);
        $exitCode = $this->tester->execute([]);

        self::assertNotSame(Command::SUCCESS, $exitCode);
        self::assertStringContainsString('est déjà pris', $this->normalizedDisplay());
        self::assertSame(1, $this->countUsers());
    }

    public function testRefusesToRunWithoutInteraction(): void
    {
        $exitCode = $this->tester->execute(['identifier' => 'jef'], ['interactive' => false]);

        self::assertNotSame(Command::SUCCESS, $exitCode);
        self::assertSame(0, $this->countUsers());
    }

    private function findUser(string $identifier): ?User
    {
        return self::getContainer()->get(UserRepository::class)->findByIdentifier($identifier);
    }

    private function countUsers(): int
    {
        $count = self::getContainer()->get(Connection::class)->fetchOne('SELECT COUNT(*) FROM app_user');

        return is_numeric($count) ? (int) $count : -1;
    }

    /**
     * SymfonyStyle wraps long messages: compare them on one line.
     */
    private function normalizedDisplay(): string
    {
        return (string) preg_replace('/\s+/', ' ', str_replace(['[ERROR]', '!'], ' ', $this->tester->getDisplay()));
    }
}
