<?php

declare(strict_types=1);

namespace App\Catalog\Domain\Brand;

interface BrandRepository
{
    /**
     * Adds a new brand. The command bus transaction writes it.
     */
    public function add(Brand $brand): void;

    /**
     * @throws BrandNotFound
     */
    public function get(BrandId $id): Brand;

    /**
     * Removes a brand. The command bus transaction writes it.
     */
    public function remove(Brand $brand): void;
}
