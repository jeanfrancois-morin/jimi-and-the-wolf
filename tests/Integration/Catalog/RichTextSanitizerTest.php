<?php

declare(strict_types=1);

namespace App\Tests\Integration\Catalog;

use App\Catalog\Application\RichText\RichTextSanitizer;
use App\Catalog\Infrastructure\RichText\SymfonyRichTextSanitizer;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

/**
 * The "app.rich_text" sanitizer of config/packages/html_sanitizer.yaml.
 */
#[CoversClass(SymfonyRichTextSanitizer::class)]
final class RichTextSanitizerTest extends KernelTestCase
{
    private RichTextSanitizer $sanitizer;

    protected function setUp(): void
    {
        self::bootKernel();
        $this->sanitizer = self::getContainer()->get(SymfonyRichTextSanitizer::class);
    }

    public function testKeepsTheTagsOfTheEditor(): void
    {
        $html = '<div>Une <strong>marque</strong> <em>américaine</em> <del>texane</del><br>de Fullerton.</div>'
            .'<h2>Histoire</h2><h3>Débuts</h3>'
            .'<blockquote>Citation</blockquote><pre>code</pre><ul><li>un</li></ul><ol><li>deux</li></ol>';

        // The sanitizer writes void elements in XHTML style.
        self::assertSame(str_replace('<br>', '<br />', $html), $this->sanitizer->sanitize($html));
    }

    public function testALinkGetsRelAndLosesTarget(): void
    {
        self::assertSame(
            '<div><a href="https://www.fender.com" rel="noopener noreferrer">Fender</a></div>',
            $this->sanitizer->sanitize('<div><a href="https://www.fender.com" target="_blank">Fender</a></div>'),
        );
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function hostileHtml(): iterable
    {
        yield 'script' => ['<div>Avant<script>alert(1)</script> après</div>', '<div>Avant après</div>'];
        yield 'event handler' => ['<div onclick="alert(1)">Texte</div>', '<div>Texte</div>'];
        yield 'javascript link' => ['<div><a href="javascript:alert(1)">Lien</a></div>', '<div><a rel="noopener noreferrer">Lien</a></div>'];
        yield 'image' => ['<div>Texte<img src="x" onerror="alert(1)"></div>', '<div>Texte</div>'];
        yield 'h1 keeps its text' => ['<h1>Titre</h1><div>Texte</div>', 'Titre<div>Texte</div>'];
        yield 'h4 keeps its text' => ['<h4>Détail</h4><div>Texte</div>', 'Détail<div>Texte</div>'];
        yield 'style' => ['<div style="color:red">Texte</div><style>div{}</style>', '<div>Texte</div>'];
    }

    #[DataProvider('hostileHtml')]
    public function testRemovesWhatIsNotAllowedAndKeepsTheText(string $html, string $expected): void
    {
        self::assertSame($expected, $this->sanitizer->sanitize($html));
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function emptyHtml(): iterable
    {
        yield 'nothing' => [''];
        yield 'emptied editor' => ['<div><br></div>'];
        yield 'spaces' => ["<div>&nbsp; \n</div>"];
        yield 'only an image' => ['<img src="x">'];
    }

    #[DataProvider('emptyHtml')]
    public function testHtmlWithoutTextIsStoredEmpty(string $html): void
    {
        self::assertSame('', $this->sanitizer->sanitize($html));
    }

    public function testALongPresentationIsNotCut(): void
    {
        $html = '<div>'.str_repeat('Fender ', 10_000).'</div>';

        self::assertSame($html, $this->sanitizer->sanitize($html));
    }
}
