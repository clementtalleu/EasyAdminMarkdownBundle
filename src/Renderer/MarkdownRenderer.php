<?php

declare(strict_types=1);

namespace ClementTalleu\EasyAdminMarkdownBundle\Renderer;

use League\CommonMark\ConverterInterface;
use League\CommonMark\GithubFlavoredMarkdownConverter;

/**
 * Default Markdown renderer, backed by "league/commonmark".
 *
 * Raw HTML embedded in the Markdown source is escaped and unsafe links are
 * stripped, so the rendered output is safe to display in the admin backend.
 *
 * @author Clément Talleu <https://github.com/clementtalleu>
 */
final class MarkdownRenderer implements MarkdownRendererInterface
{
    private ?ConverterInterface $converter;

    public function __construct(?ConverterInterface $converter = null)
    {
        $this->converter = $converter;
    }

    public function isAvailable(): bool
    {
        return null !== $this->converter || class_exists(GithubFlavoredMarkdownConverter::class);
    }

    public function render(string $markdown): string
    {
        return $this->getConverter()->convert($markdown)->getContent();
    }

    private function getConverter(): ConverterInterface
    {
        if (null !== $this->converter) {
            return $this->converter;
        }

        if (!class_exists(GithubFlavoredMarkdownConverter::class)) {
            throw new \LogicException('To render Markdown as HTML you must install the "league/commonmark" package. Try running "composer require league/commonmark".');
        }

        return $this->converter = new GithubFlavoredMarkdownConverter([
            'html_input' => 'escape',
            'allow_unsafe_links' => false,
        ]);
    }
}
