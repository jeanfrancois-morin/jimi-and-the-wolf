<?php

declare(strict_types=1);

namespace App\Shared\Application\Validation;

/**
 * Runs the independent checks of a command, keeps every refusal, then throws them together:
 * the author sees all the mistakes of a form at once.
 *
 *     $checks = new InputChecks();
 *     $title = $checks->run(fn (): string => RecordName::normalize($command->title));
 *     $year = $checks->run(fn (): ?SongYear => SongYear::fromNullable($command->year, $currentYear));
 *     $checks->throwIfAnyFailed(); // before using $title or $year
 *
 * A refusal is a \DomainException or an \InvalidArgumentException, the types of the exceptions
 * of the domain; any other exception goes through at once.
 */
final class InputChecks
{
    /** @var list<\DomainException|\InvalidArgumentException> */
    private array $failures = [];

    /**
     * @template T
     *
     * @param callable(): T $check
     *
     * @return T|null null when the check failed
     */
    public function run(callable $check): mixed
    {
        try {
            return $check();
        } catch (\DomainException|\InvalidArgumentException $failure) {
            $this->failures[] = $failure;

            return null;
        }
    }

    /**
     * One refusal is thrown as is; several are thrown together in an InvalidInput.
     *
     * @throws \DomainException|\InvalidArgumentException
     */
    public function throwIfAnyFailed(): void
    {
        if ([] === $this->failures) {
            return;
        }

        if (1 === \count($this->failures)) {
            throw $this->failures[0];
        }

        throw InvalidInput::because($this->failures);
    }
}
