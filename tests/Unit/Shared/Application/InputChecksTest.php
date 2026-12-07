<?php

declare(strict_types=1);

namespace App\Tests\Unit\Shared\Application;

use App\Shared\Application\Validation\InputChecks;
use App\Shared\Application\Validation\InvalidInput;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(InputChecks::class)]
#[CoversClass(InvalidInput::class)]
final class InputChecksTest extends TestCase
{
    public function testPassingChecksGiveTheirValuesAndThrowNothing(): void
    {
        $checks = new InputChecks();

        self::assertSame('Crossroads', $checks->run(static fn (): string => 'Crossroads'));
        self::assertSame([], $checks->run(static fn (): array => []));
        $checks->throwIfAnyFailed();
    }

    public function testOneRefusalIsThrownAsIs(): void
    {
        $refusal = new \InvalidArgumentException('year');
        $checks = new InputChecks();

        $checks->run(static fn (): int => throw $refusal);
        $checks->run(static fn (): string => 'Crossroads');

        try {
            $checks->throwIfAnyFailed();
            self::fail('Nothing was thrown.');
        } catch (\InvalidArgumentException $exception) {
            self::assertSame($refusal, $exception);
        }
    }

    public function testSeveralRefusalsAreThrownTogetherInTheOrderOfTheChecks(): void
    {
        $title = new \InvalidArgumentException('title');
        $performer = new \DomainException('performer');
        $checks = new InputChecks();

        $checks->run(static fn (): string => throw $title);
        $checks->run(static fn (): string => throw $performer);

        try {
            $checks->throwIfAnyFailed();
            self::fail('Nothing was thrown.');
        } catch (InvalidInput $exception) {
            self::assertSame([$title, $performer], $exception->reasons());
            self::assertSame($title, $exception->getPrevious());
        }
    }

    public function testAnyOtherExceptionGoesThroughAtOnce(): void
    {
        $checks = new InputChecks();

        $this->expectException(\RuntimeException::class);
        $checks->run(static fn (): string => throw new \RuntimeException('database'));
    }
}
