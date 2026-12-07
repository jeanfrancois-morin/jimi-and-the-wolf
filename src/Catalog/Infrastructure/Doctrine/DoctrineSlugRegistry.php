<?php

declare(strict_types=1);

namespace App\Catalog\Infrastructure\Doctrine;

use App\Catalog\Domain\Slug\Slug;
use App\Catalog\Domain\Slug\SlugRegistry;
use App\Catalog\Domain\Slug\SlugScope;
use Doctrine\DBAL\Connection;

/**
 * Looks the slug up in the table of its scope. The history table of AD-10 joins in with stories 1.7 and 1.12.
 */
final readonly class DoctrineSlugRegistry implements SlugRegistry
{
    public function __construct(private Connection $connection)
    {
    }

    public function isTaken(SlugScope $scope, Slug $slug): bool
    {
        $table = match ($scope) {
            SlugScope::Brand => 'brand',
            SlugScope::Model => 'model',
            SlugScope::Artist => 'artist',
            SlugScope::Song => 'song',
        };

        return false !== $this->connection->fetchOne(
            \sprintf('SELECT 1 FROM %s WHERE slug = :slug', $table),
            ['slug' => $slug->toString()],
        );
    }
}
