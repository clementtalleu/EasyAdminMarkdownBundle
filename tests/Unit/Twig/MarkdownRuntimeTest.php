<?php

declare(strict_types=1);

namespace ClementTalleu\EasyAdminMarkdownBundle\Tests\Unit\Twig;

use ClementTalleu\EasyAdminMarkdownBundle\Renderer\MarkdownRendererInterface;
use ClementTalleu\EasyAdminMarkdownBundle\Twig\MarkdownRuntime;
use PHPUnit\Framework\TestCase;

final class MarkdownRuntimeTest extends TestCase
{
    public function testItReturnsEmptyStringForNull(): void
    {
        $runtime = new MarkdownRuntime($this->createRenderer(true));

        self::assertSame('', $runtime->toHtml(null));
    }

    public function testItReturnsEmptyStringForBlankContent(): void
    {
        $runtime = new MarkdownRuntime($this->createRenderer(true));

        self::assertSame('', $runtime->toHtml("   \n  "));
    }

    public function testItDelegatesToTheRendererWhenAvailable(): void
    {
        $renderer = $this->createMock(MarkdownRendererInterface::class);
        $renderer->method('isAvailable')->willReturn(true);
        $renderer->expects(self::once())
            ->method('render')
            ->with('# Title')
            ->willReturn('<h1>Title</h1>');

        $runtime = new MarkdownRuntime($renderer);

        self::assertSame('<h1>Title</h1>', $runtime->toHtml('# Title'));
    }

    public function testItFallsBackToEscapedTextWhenRendererIsUnavailable(): void
    {
        $renderer = $this->createMock(MarkdownRendererInterface::class);
        $renderer->method('isAvailable')->willReturn(false);
        $renderer->expects(self::never())->method('render');

        $runtime = new MarkdownRuntime($renderer);

        $html = $runtime->toHtml("<b>hi</b>\nsecond line");

        self::assertStringContainsString('&lt;b&gt;hi&lt;/b&gt;', $html);
        self::assertStringContainsString('<br', $html);
        self::assertStringNotContainsString('<b>hi</b>', $html);
    }

    public function testToTextReturnsEmptyStringForNull(): void
    {
        $runtime = new MarkdownRuntime($this->createRenderer(true));

        self::assertSame('', $runtime->toText(null));
    }

    public function testToTextStripsMarkdownSyntaxAndHtml(): void
    {
        $renderer = $this->createMock(MarkdownRendererInterface::class);
        $renderer->method('isAvailable')->willReturn(true);
        $renderer->method('render')->willReturn("<h1>Title</h1>\n<p>Some <strong>bold</strong> text &amp; more.</p>");

        $runtime = new MarkdownRuntime($renderer);

        self::assertSame('Title Some bold text & more.', $runtime->toText('# Title'));
    }

    public function testToTextFallsBackToCollapsedSourceWhenUnavailable(): void
    {
        $renderer = $this->createMock(MarkdownRendererInterface::class);
        $renderer->method('isAvailable')->willReturn(false);
        $renderer->expects(self::never())->method('render');

        $runtime = new MarkdownRuntime($renderer);

        self::assertSame('# Title with spaces', $runtime->toText("#   Title\n\nwith   spaces"));
    }

    private function createRenderer(bool $available): MarkdownRendererInterface
    {
        $renderer = $this->createMock(MarkdownRendererInterface::class);
        $renderer->method('isAvailable')->willReturn($available);

        return $renderer;
    }
}
