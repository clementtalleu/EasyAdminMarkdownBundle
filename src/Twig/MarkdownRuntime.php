<?php

declare(strict_types=1);

namespace ClementTalleu\EasyAdminMarkdownBundle\Twig;

use ClementTalleu\EasyAdminMarkdownBundle\Renderer\MarkdownRendererInterface;
use Twig\Extension\RuntimeExtensionInterface;

/**
 * Runtime backing the "ea_markdown_to_html" Twig filter.
 *
 * @author Clément Talleu <https://github.com/clementtalleu>
 */
final class MarkdownRuntime implements RuntimeExtensionInterface
{
    public function __construct(private readonly MarkdownRendererInterface $renderer)
    {
    }

    /**
     * Converts Markdown to HTML, gracefully falling back to escaped plain text
     * when no Markdown engine is available.
     */
    public function toHtml(?string $markdown): string
    {
        if (null === $markdown || '' === trim($markdown)) {
            return '';
        }

        if (!$this->renderer->isAvailable()) {
            return nl2br(htmlspecialchars($markdown, \ENT_QUOTES | \ENT_SUBSTITUTE, 'UTF-8'));
        }

        return $this->renderer->render($markdown);
    }

    /**
     * Converts Markdown to a plain-text excerpt (no Markdown syntax, no HTML),
     * suitable for the "index" page where a readable preview is enough.
     */
    public function toText(?string $markdown): string
    {
        if (null === $markdown || '' === trim($markdown)) {
            return '';
        }

        if (!$this->renderer->isAvailable()) {
            return $this->collapseWhitespace($markdown);
        }

        $text = html_entity_decode(strip_tags($this->renderer->render($markdown)), \ENT_QUOTES | \ENT_HTML5, 'UTF-8');

        return $this->collapseWhitespace($text);
    }

    private function collapseWhitespace(string $text): string
    {
        return trim((string) preg_replace('/\s+/u', ' ', $text));
    }
}
