<?php

declare(strict_types=1);

namespace App\Tests\Unit\Catalog\Domain;

use App\Catalog\Domain\Brand\Brand;
use App\Catalog\Domain\Brand\BrandId;
use App\Catalog\Domain\Slug\Slug;
use App\Catalog\Domain\Slug\SlugScope;
use App\Catalog\Domain\Slug\SlugService;
use App\Tests\Unit\Catalog\Fixture\InMemoryBrandRepository;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(SlugService::class)]
final class SlugServiceTest extends TestCase
{
    public function testAFreeSlugIsKept(): void
    {
        $service = new SlugService(new InMemoryBrandRepository());

        self::assertSame('fender', $service->uniqueSlug(SlugScope::Brand, 'Fender')->toString());
    }

    public function testCollisionsTakeTheNextFreeNumericSuffix(): void
    {
        $brands = new InMemoryBrandRepository();
        foreach (['fender', 'fender-2'] as $slug) {
            $brands->add(Brand::create(BrandId::generate(), 'Fender', Slug::fromString($slug), ''));
        }

        $service = new SlugService($brands);

        self::assertSame('fender-3', $service->uniqueSlug(SlugScope::Brand, 'Fender')->toString());
    }
}
