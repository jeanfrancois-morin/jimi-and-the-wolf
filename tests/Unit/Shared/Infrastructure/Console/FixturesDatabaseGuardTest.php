<?php

declare(strict_types=1);

namespace App\Tests\Unit\Shared\Infrastructure\Console;

use App\Shared\Infrastructure\Console\FixturesDatabaseGuard;
use Doctrine\DBAL\Connection;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Event\ConsoleCommandEvent;
use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\Console\Output\BufferedOutput;
use Symfony\Contracts\Translation\TranslatorInterface;

/**
 * Fixtures run on "_dev" and "_test" databases only (story 1.2, I/O matrix).
 */
#[CoversClass(FixturesDatabaseGuard::class)]
final class FixturesDatabaseGuardTest extends TestCase
{
    /**
     * @return iterable<string, array{string}>
     */
    public static function allowedDatabases(): iterable
    {
        yield 'development' => ['app_dev'];
        yield 'test' => ['app_test'];
        yield 'test with a ParaTest token' => ['app_test3'];
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function refusedDatabases(): iterable
    {
        yield 'legacy shared database' => ['app'];
        yield 'production-like name' => ['app_prod'];
        yield '"_dev" not at the end' => ['app_dev_old'];
        yield '"_test" not at the end' => ['app_test_copy'];
        yield 'suffix without underscore' => ['appdev'];
        yield 'empty name' => [''];
    }

    #[DataProvider('allowedDatabases')]
    public function testTheFixturesRunOnAThrowawayDatabase(string $database): void
    {
        $event = $this->event(FixturesDatabaseGuard::GUARDED_COMMAND);

        $this->guard($database)($event);

        self::assertTrue($event->commandShouldRun());
        self::assertSame('', $this->eventOutput($event));
    }

    #[DataProvider('refusedDatabases')]
    public function testTheFixturesAreRefusedOnAnyOtherDatabase(string $database): void
    {
        $event = $this->event(FixturesDatabaseGuard::GUARDED_COMMAND);

        $this->guard($database)($event);

        self::assertFalse($event->commandShouldRun());
        self::assertStringContainsString(\sprintf('« %s »', $database), $this->eventOutput($event));
    }

    public function testTheNameIsReadWithoutQueryingTheDatabase(): void
    {
        $connection = $this->createMock(Connection::class);
        $connection->method('getParams')->willReturn(['dbname' => 'app']);
        $connection->expects(self::never())->method('getDatabase');
        $connection->expects(self::never())->method('executeQuery');
        $connection->expects(self::never())->method('fetchOne');
        $event = $this->event(FixturesDatabaseGuard::GUARDED_COMMAND);

        (new FixturesDatabaseGuard($connection, self::translator()))($event);

        self::assertFalse($event->commandShouldRun());
    }

    public function testAMissingDatabaseNameIsRefused(): void
    {
        $connection = $this->createStub(Connection::class);
        $connection->method('getParams')->willReturn([]);
        $event = $this->event(FixturesDatabaseGuard::GUARDED_COMMAND);

        (new FixturesDatabaseGuard($connection, self::translator()))($event);

        self::assertFalse($event->commandShouldRun());
    }

    public function testAnotherCommandIsIgnored(): void
    {
        $connection = $this->createMock(Connection::class);
        $connection->expects(self::never())->method('getParams');
        $event = $this->event('doctrine:migrations:migrate');

        (new FixturesDatabaseGuard($connection, self::translator()))($event);

        self::assertTrue($event->commandShouldRun());
    }

    public function testAnEventWithoutCommandIsIgnored(): void
    {
        $connection = $this->createMock(Connection::class);
        $connection->expects(self::never())->method('getParams');
        $event = new ConsoleCommandEvent(null, new ArrayInput([]), new BufferedOutput());

        (new FixturesDatabaseGuard($connection, self::translator()))($event);

        self::assertTrue($event->commandShouldRun());
    }

    private function guard(string $database): FixturesDatabaseGuard
    {
        $connection = $this->createStub(Connection::class);
        $connection->method('getParams')->willReturn(['dbname' => $database]);

        return new FixturesDatabaseGuard($connection, self::translator());
    }

    private function event(string $commandName): ConsoleCommandEvent
    {
        return new ConsoleCommandEvent(new Command($commandName), new ArrayInput([]), new BufferedOutput());
    }

    private function eventOutput(ConsoleCommandEvent $event): string
    {
        $output = $event->getOutput();
        self::assertInstanceOf(BufferedOutput::class, $output);

        return $output->fetch();
    }

    private static function translator(): TranslatorInterface
    {
        return new class implements TranslatorInterface {
            /**
             * @param array<string, mixed> $parameters
             */
            public function trans(?string $id, array $parameters = [], ?string $domain = null, ?string $locale = null): string
            {
                $database = $parameters['%database%'] ?? null;

                return \is_string($database) ? \sprintf('%s « %s »', $id, $database) : (string) $id;
            }

            public function getLocale(): string
            {
                return 'fr';
            }
        };
    }
}
