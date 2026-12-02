<?php

declare(strict_types=1);

namespace App\Catalog\Infrastructure\Admin;

use Doctrine\DBAL\Connection;
use Symfony\Contracts\Service\ResetInterface;

/**
 * Names of all the brands, drafts included, sorted by name (French collation): the brand
 * choices of the model form, and the brand part of the names in the model list.
 *
 * Read once per request; reset between requests of the FrankenPHP worker.
 */
final class BrandNames implements ResetInterface
{
    /** @var array<string, string>|null name by brand id */
    private ?array $names = null;

    /** @var array<string, string>|null slug by brand id */
    private ?array $slugs = null;

    public function __construct(private readonly Connection $connection)
    {
    }

    /**
     * @return array<string, string> brand id => name, sorted by name
     */
    public function all(): array
    {
        if (null === $this->names) {
            $this->names = [];
            $this->slugs = [];
            foreach ($this->connection->fetchAllAssociative('SELECT id, name, slug FROM brand ORDER BY name, slug') as $row) {
                ['id' => $id, 'name' => $name, 'slug' => $slug] = $row;
                if (!\is_string($id) || !\is_string($name) || !\is_string($slug)) {
                    throw new \UnexpectedValueException('A brand row has a non-string id, name or slug.');
                }

                $this->names[$id] = $name;
                $this->slugs[$id] = $slug;
            }
        }

        return $this->names;
    }

    /**
     * Choices of a form: label => brand id. Two brands of the same name are told apart by their slug.
     *
     * @return array<string, string>
     */
    public function choices(): array
    {
        $names = $this->all();
        $counts = array_count_values($names);

        $choices = [];
        foreach ($names as $id => $name) {
            $label = $counts[$name] > 1 ? \sprintf('%s (%s)', $name, $this->slugs[$id] ?? $id) : $name;
            $choices[$label] = $id;
        }

        return $choices;
    }

    public function nameOf(string $brandId): string
    {
        return $this->all()[$brandId] ?? '';
    }

    public function reset(): void
    {
        $this->names = null;
        $this->slugs = null;
    }
}
