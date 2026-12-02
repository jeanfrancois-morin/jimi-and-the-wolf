<?php

declare(strict_types=1);

namespace App\Catalog\Infrastructure\RichText;

use App\Catalog\Application\RichText\RichTextSanitizer;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerInterface;

/**
 * The "app.rich_text" sanitizer of config/packages/html_sanitizer.yaml: the tags of the Trix
 * editor, without attachments, with h2 and h3 as the only headings.
 */
final readonly class SymfonyRichTextSanitizer implements RichTextSanitizer
{
    public function __construct(
        #[Autowire(service: 'html_sanitizer.sanitizer.app.rich_text')]
        private HtmlSanitizerInterface $sanitizer,
    ) {
    }

    public function sanitize(string $html): string
    {
        $sanitized = trim($this->sanitizer->sanitize($html));

        // Trix leaves "<div><br></div>" in an emptied editor: no text means no presentation.
        $text = html_entity_decode(strip_tags($sanitized), \ENT_QUOTES | \ENT_HTML5, 'UTF-8');
        if ('' === trim($text, " \t\n\r\0\x0B\u{A0}")) {
            return '';
        }

        return $sanitized;
    }
}
