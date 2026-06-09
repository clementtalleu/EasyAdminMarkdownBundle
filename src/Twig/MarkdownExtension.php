<?php

declare(strict_types=1);

namespace ClementTalleu\EasyAdminMarkdownBundle\Twig;

use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;

/**
 * Registers the "ea_markdown_to_html" Twig filter.
 *
 * The filter name is intentionally namespaced with the "ea_" prefix to avoid
 * collisions with the "markdown_to_html" filter provided by "twig/markdown-extra".
 *
 * @author Clément Talleu <https://github.com/clementtalleu>
 */
final class MarkdownExtension extends AbstractExtension
{
    public function getFilters(): array
    {
        return [
            new TwigFilter(
                'ea_markdown_to_html',
                [MarkdownRuntime::class, 'toHtml'],
                ['is_safe' => ['html']],
            ),
            // Plain-text excerpt: intentionally NOT marked as safe HTML, so Twig
            // escapes it on output.
            new TwigFilter(
                'ea_markdown_to_text',
                [MarkdownRuntime::class, 'toText'],
            ),
        ];
    }
}
