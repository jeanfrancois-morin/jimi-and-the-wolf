<?php

declare(strict_types=1);

namespace App\Identity\UI\Console;

use App\Identity\Application\CreateAuthor;
use App\Identity\Application\CreateAuthorHandler;
use App\Identity\Application\PasswordTooShort;
use App\Identity\Domain\IdentifierAlreadyTaken;
use App\Identity\Domain\InvalidIdentifier;
use App\Identity\Domain\User;
use App\Identity\Domain\UserId;
use App\Shared\Application\Bus\CommandBus;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Question\Question;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Contracts\Translation\TranslatorInterface;

/**
 * Creates the account of an author. The identifier is chosen by the person who runs the
 * command: nothing is imposed nor prefilled. The password is typed twice, hidden.
 */
#[AsCommand(name: 'app:author:create', description: 'Creates an author account for the back-office')]
final class CreateAuthorCommand extends Command
{
    public function __construct(
        private readonly CommandBus $commandBus,
        private readonly TranslatorInterface $translator,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->addArgument('identifier', InputArgument::OPTIONAL, 'Login identifier, without whitespace (asked if missing)');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        if (!$input->isInteractive()) {
            $io->error($this->translator->trans('console.author.interactive_only'));

            return Command::FAILURE;
        }

        $identifier = $input->getArgument('identifier');
        if (!\is_string($identifier)) {
            $identifier = $this->ask($io, new Question($this->translator->trans('console.author.ask_identifier')));
        }

        try {
            // Checked before the password is typed: nobody types a password for nothing.
            User::normalizeIdentifier($identifier);
        } catch (InvalidIdentifier) {
            return $this->fail($io, 'console.author.invalid_identifier');
        }

        $password = $this->askHidden($io, 'console.author.ask_password');
        if (mb_strlen($password, 'UTF-8') < CreateAuthorHandler::PASSWORD_MIN_LENGTH) {
            return $this->fail($io, 'console.author.password_too_short');
        }

        if ($password !== $this->askHidden($io, 'console.author.ask_password_confirmation')) {
            return $this->fail($io, 'console.author.password_mismatch');
        }

        try {
            $this->commandBus->dispatch(new CreateAuthor(UserId::generate()->toString(), $identifier, $password));
        } catch (InvalidIdentifier) {
            return $this->fail($io, 'console.author.invalid_identifier');
        } catch (IdentifierAlreadyTaken) {
            return $this->fail($io, 'console.author.identifier_taken', ['%identifier%' => mb_strtolower($identifier, 'UTF-8')]);
        } catch (PasswordTooShort) {
            return $this->fail($io, 'console.author.password_too_short');
        }

        $io->success($this->translator->trans('console.author.created', ['%identifier%' => mb_strtolower($identifier, 'UTF-8')]));

        return Command::SUCCESS;
    }

    private function askHidden(SymfonyStyle $io, string $questionKey): string
    {
        $question = new Question($this->translator->trans($questionKey, ['%min%' => CreateAuthorHandler::PASSWORD_MIN_LENGTH]));
        $question->setHidden(true);
        // A password is taken as typed: its spaces count, only the end of line is dropped.
        $question->setTrimmable(false);

        return rtrim($this->ask($io, $question), "\r\n");
    }

    private function ask(SymfonyStyle $io, Question $question): string
    {
        $answer = $io->askQuestion($question);

        return \is_string($answer) ? $answer : '';
    }

    /**
     * @param array<string, int|string> $parameters
     */
    private function fail(SymfonyStyle $io, string $messageKey, array $parameters = []): int
    {
        $io->error($this->translator->trans($messageKey, ['%min%' => CreateAuthorHandler::PASSWORD_MIN_LENGTH] + $parameters));

        return Command::FAILURE;
    }
}
