<?php

declare(strict_types=1);

namespace App\Catalog\Domain\Slug;

/**
 * The only producer of slugs (AD-10): unique within a scope, with a numeric suffix on a collision.
 */
final readonly class SlugService
{
    public function __construct(private SlugRegistry $registry)
    {
    }

    /**
     * @throws UnsluggableText
     */
    public function uniqueSlug(SlugScope $scope, string $name): Slug
    {
        $base = Slug::fromText($name);
        $candidate = $base;

        for ($number = 2; $this->registry->isTaken($scope, $candidate); ++$number) {
            $candidate = $base->withSuffix($number);
        }

        return $candidate;
    }
}
