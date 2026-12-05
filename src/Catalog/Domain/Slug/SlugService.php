<?php

declare(strict_types=1);

namespace App\Catalog\Domain\Slug;

/**
 * The only producer of slugs (AD-10): unique within a scope, with a numeric suffix on a collision;
 * a song first tries its performer as a suffix.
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

    /**
     * The slug of a song: its title if free ("crossroads"), else its title and its performer
     * ("crossroads-cream"), else the latter with a numeric suffix ("crossroads-cream-2").
     *
     * @throws UnsluggableText when the title gives no slug
     */
    public function uniqueSongSlug(string $title, string $performerName): Slug
    {
        $titleOnly = Slug::fromText($title);
        if (!$this->registry->isTaken(SlugScope::Song, $titleOnly)) {
            return $titleOnly;
        }

        return $this->uniqueSlug(SlugScope::Song, $title.' '.$performerName);
    }
}
