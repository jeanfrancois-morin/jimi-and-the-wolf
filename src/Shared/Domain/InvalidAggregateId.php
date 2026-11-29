<?php

declare(strict_types=1);

namespace App\Shared\Domain;

final class InvalidAggregateId extends \InvalidArgumentException
{
    /**
     * @param class-string<AggregateId> $idClass
     */
    public static function notAUuid(string $idClass, string $value): self
    {
        return new self(\sprintf('"%s" is not a valid UUID for %s.', $value, $idClass));
    }

    /**
     * @param class-string<AggregateId> $idClass
     */
    public static function notAUuidV7(string $idClass, string $value): self
    {
        return new self(\sprintf('"%s" is not a UUID v7, as required for %s.', $value, $idClass));
    }
}
