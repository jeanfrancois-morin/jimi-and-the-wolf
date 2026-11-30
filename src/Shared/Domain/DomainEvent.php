<?php

declare(strict_types=1);

namespace App\Shared\Domain;

use Symfony\Component\Uid\Uuid;

/**
 * A fact that happened in the domain, named in the past tense (AppearancePublished...).
 *
 * Events are recorded by aggregates, then collected and sent to the outbox by the
 * command bus (AD-14). Their handlers are idempotent on eventId().
 */
interface DomainEvent
{
    public function eventId(): Uuid;

    public function occurredAt(): \DateTimeImmutable;
}
