<?php

declare(strict_types=1);

namespace App\Tests\Unit\Catalog\Fixture;

use App\Catalog\Application\RichText\RichTextSanitizer;

/**
 * Marks what it sanitized, so that a test sees the handler went through it.
 */
final class PassThroughRichTextSanitizer implements RichTextSanitizer
{
    public function sanitize(string $html): string
    {
        return '' === $html ? '' : '[sanitized]'.$html;
    }
}
