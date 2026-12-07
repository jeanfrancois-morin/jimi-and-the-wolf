<?php

declare(strict_types=1);

namespace App\Shared\Application\Validation;

/**
 * Several values of one command were refused at once: the reasons, in the order of the checks,
 * so that a form can show each of them under its field instead of one per sending.
 */
final class InvalidInput extends \InvalidArgumentException
{
    /**
     * @param non-empty-list<\Throwable> $reasons
     */
    private function __construct(private readonly array $reasons)
    {
        parent::__construct(implode(' ', array_map(static fn (\Throwable $reason): string => $reason->getMessage(), $reasons)), 0, $reasons[0]);
    }

    /**
     * @param non-empty-list<\Throwable> $reasons
     */
    public static function because(array $reasons): self
    {
        return new self($reasons);
    }

    /**
     * @return non-empty-list<\Throwable>
     */
    public function reasons(): array
    {
        return $this->reasons;
    }
}
