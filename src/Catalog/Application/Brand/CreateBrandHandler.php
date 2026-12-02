<?php

declare(strict_types=1);

namespace App\Catalog\Application\Brand;

use App\Catalog\Application\RichText\RichTextSanitizer;
use App\Catalog\Domain\Brand\Brand;
use App\Catalog\Domain\Brand\BrandId;
use App\Catalog\Domain\Brand\BrandRepository;
use App\Catalog\Domain\Naming\InvalidRecordName;
use App\Catalog\Domain\Naming\RecordName;
use App\Catalog\Domain\Slug\SlugScope;
use App\Catalog\Domain\Slug\SlugService;
use App\Catalog\Domain\Slug\UnsluggableText;

/**
 * Creates a draft brand with a unique slug (AD-8, AD-10).
 */
final readonly class CreateBrandHandler
{
    public function __construct(
        private BrandRepository $brands,
        private SlugService $slugs,
        private RichTextSanitizer $sanitizer,
    ) {
    }

    /**
     * @throws InvalidRecordName
     */
    public function __invoke(CreateBrand $command): void
    {
        $name = RecordName::normalize($command->name);

        try {
            $slug = $this->slugs->uniqueSlug(SlugScope::Brand, $name);
        } catch (UnsluggableText) {
            throw InvalidRecordName::noLetterOrDigit();
        }

        $this->brands->add(Brand::create(
            BrandId::fromString($command->brandId),
            $name,
            $slug,
            $this->sanitizer->sanitize($command->presentation),
        ));
    }
}
