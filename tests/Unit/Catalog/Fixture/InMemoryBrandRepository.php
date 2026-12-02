<?php

declare(strict_types=1);

namespace App\Tests\Unit\Catalog\Fixture;

use App\Catalog\Domain\Brand\Brand;
use App\Catalog\Domain\Brand\BrandId;
use App\Catalog\Domain\Brand\BrandNotFound;
use App\Catalog\Domain\Brand\BrandRepository;
use App\Catalog\Domain\Slug\Slug;
use App\Catalog\Domain\Slug\SlugRegistry;
use App\Catalog\Domain\Slug\SlugScope;

/**
 * Brands in memory, which also answers for the slugs of the "brand" scope.
 */
final class InMemoryBrandRepository implements BrandRepository, SlugRegistry
{
    /** @var array<string, Brand> indexed by id */
    private array $brands = [];

    public function add(Brand $brand): void
    {
        $this->brands[$brand->id()->toString()] = $brand;
    }

    public function get(BrandId $id): Brand
    {
        return $this->brands[$id->toString()] ?? throw BrandNotFound::id($id);
    }

    public function remove(Brand $brand): void
    {
        unset($this->brands[$brand->id()->toString()]);
    }

    public function isTaken(SlugScope $scope, Slug $slug): bool
    {
        foreach ($this->brands as $brand) {
            if ($brand->slug()->equals($slug)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @return list<Brand>
     */
    public function all(): array
    {
        return array_values($this->brands);
    }
}
