<?php

declare(strict_types=1);

namespace App\Catalog\Application\RichText;

/**
 * Cleans the HTML typed in the rich text editor before it is stored.
 */
interface RichTextSanitizer
{
    /**
     * Returns HTML made of allowed tags only, or an empty string when no text is left.
     */
    public function sanitize(string $html): string;
}
