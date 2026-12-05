<?php

declare(strict_types=1);

namespace App\Tests\Integration\Shared\Messenger\Fixture;

use Doctrine\DBAL\Connection;

/**
 * The table of TestAggregate, which the test mapping declares but no migration creates: every
 * test that needs it, or that compares the mapping with the database, creates it first, so that
 * the result does not depend on the order in which the tests run.
 */
final class TestAggregateTable
{
    public static function create(Connection $connection): void
    {
        $connection->executeStatement(
            'CREATE TABLE IF NOT EXISTS test_aggregate (id UUID NOT NULL PRIMARY KEY, name VARCHAR(255) NOT NULL)',
        );
    }
}
