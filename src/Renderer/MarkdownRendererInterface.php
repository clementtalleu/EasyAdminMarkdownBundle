<?php

declare(strict_types=1);

namespace ClementTalleu\EasyAdminMarkdownBundle\Renderer;

/**
 * Converts a Markdown string into a sanitized HTML string.
 *
 * @author Clément Talleu <https://github.com/clementtalleu>
 */
interface MarkdownRendererInterface
{
    /**
     * Whether a Markdown engine is available to perform the conversion.
     */
    public function isAvailable(): bool;

    /**
     * Converts the given Markdown into safe HTML.
     *
     * @throws \LogicException if no Markdown engine is available
     */
    public function render(string $markdown): string;
}
