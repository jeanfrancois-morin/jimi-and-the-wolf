<?php

declare(strict_types=1);

namespace App\Shared\Infrastructure\Console;

use Doctrine\DBAL\Connection;
use Symfony\Component\Console\ConsoleEvents;
use Symfony\Component\Console\Event\ConsoleCommandEvent;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Contracts\Translation\TranslatorInterface;

/**
 * Fixtures only ever run on a throwaway database: one whose name ends with "_dev" or
 * "_test". Any other database (the content instance's real content, a legacy "app"…)
 * disables the command before it sends a single query: the name is read from the
 * connection parameters (story 1.2).
 */
#[AsEventListener(event: ConsoleEvents::COMMAND)]
final readonly class FixturesDatabaseGuard
{
    public const string GUARDED_COMMAND = 'doctrine:fixtures:load';

    /** "_dev" or "_test", the latter possibly followed by ParaTest's TEST_TOKEN ("app_test3"). */
    private const string ALLOWED_NAME = '/_(?:dev|test\d*)$/D';

    public function __construct(
        private Connection $connection,
        private TranslatorInterface $translator,
    ) {
    }

    public function __invoke(ConsoleCommandEvent $event): void
    {
        if (self::GUARDED_COMMAND !== $event->getCommand()?->getName()) {
            return;
        }

        // The configured name, read without any query (the database may not even exist).
        $database = $this->connection->getParams()['dbname'] ?? null;
        $database = \is_string($database) ? $database : '';
        if (self::isAllowed($database)) {
            return;
        }

        $event->disableCommand();
        $event->getOutput()->writeln(\sprintf('<error>%s</error>', $this->translator->trans(
            'console.fixtures.refused_database',
            ['%database%' => $database],
        )));
    }

    public static function isAllowed(string $database): bool
    {
        return 1 === preg_match(self::ALLOWED_NAME, $database);
    }
}
