<?php

declare(strict_types=1);

namespace App\Catalog\Domain\Slug;

/**
 * The text gives an empty slug: it has no letter nor digit.
 */
final class UnsluggableText extends \InvalidArgumentException
{
    public static function text(string $text): self
    {
        return new self(\sprintf('"%s" has no letter nor digit to build a slug from.', $text));
    }
}
