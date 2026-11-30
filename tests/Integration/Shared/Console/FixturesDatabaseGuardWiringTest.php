<?php

declare(strict_types=1);

namespace App\Tests\Integration\Shared\Console;

use App\Shared\Infrastructure\Console\FixturesDatabaseGuard;
use Doctrine\DBAL\Connection;
use PHPUnit\Framework\Attributes\CoversClass;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Console\ConsoleEvents;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

/**
 * The test kernel runs on "app_test", stores its images under var/uploads/app_test and
 * guards the fixtures command (story 1.2).
 */
#[CoversClass(FixturesDatabaseGuard::class)]
final class FixturesDatabaseGuardWiringTest extends KernelTestCase
{
    public function testTheGuardListensToEveryConsoleCommand(): void
    {
        $dispatcher = self::getContainer()->get(EventDispatcherInterface::class);

        $guards = array_filter(
            $dispatcher->getListeners(ConsoleEvents::COMMAND),
            static fn (mixed $listener): bool => $listener instanceof FixturesDatabaseGuard
                || (\is_array($listener) && $listener[0] instanceof FixturesDatabaseGuard),
        );

        self::assertCount(1, $guards);
    }

    public function testTheTestKernelUsesTheTestDatabase(): void
    {
        $database = self::getContainer()->get(Connection::class)->getDatabase();

        self::assertIsString($database);
        self::assertMatchesRegularExpression('/^app_test\d*$/', $database);
        self::assertTrue(FixturesDatabaseGuard::isAllowed($database));
    }

    public function testImagesAreStoredUnderTheTestDatabaseName(): void
    {
        $uploadsDir = self::getContainer()->getParameter('app.uploads_dir');

        self::assertMatchesRegularExpression('#/var/uploads/app_test\d*$#', $uploadsDir);
    }

    public function testTheRefusalMessageIsTranslated(): void
    {
        $message = self::getContainer()->get(TranslatorInterface::class)
            ->trans('console.fixtures.refused_database', ['%database%' => 'app']);

        self::assertStringContainsString('« app »', $message);
        self::assertStringNotContainsString('console.fixtures', $message);
    }
}
