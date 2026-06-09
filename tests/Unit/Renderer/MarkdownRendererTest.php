<?php

declare(strict_types=1);

namespace ClementTalleu\EasyAdminMarkdownBundle\Tests\Unit\Renderer;

use ClementTalleu\EasyAdminMarkdownBundle\Renderer\MarkdownRenderer;
use League\CommonMark\ConverterInterface;
use League\CommonMark\Output\RenderedContentInterface;
use PHPUnit\Framework\TestCase;

final class MarkdownRendererTest extends TestCase
{
    public function testIsAvailableWhenCommonMarkIsInstalled(): void
    {
        self::assertTrue((new MarkdownRenderer())->isAvailable());
    }

    public function testItConvertsMarkdownToHtml(): void
    {
        $html = (new MarkdownRenderer())->render('# Title');

        self::assertStringContainsString('<h1>Title</h1>', $html);
    }

    public function testItConvertsInlineMarkdown(): void
    {
        $html = (new MarkdownRenderer())->render('This is **bold** and _italic_.');

        self::assertStringContainsString('<strong>bold</strong>', $html);
        self::assertStringContainsString('<em>italic</em>', $html);
    }

    public function testItEscapesRawHtmlToPreventXss(): void
    {
        $html = (new MarkdownRenderer())->render('<script>alert("xss")</script>');

        self::assertStringNotContainsString('<script>', $html);
        self::assertStringContainsString('&lt;script&gt;', $html);
    }

    public function testItStripsUnsafeLinks(): void
    {
        $html = (new MarkdownRenderer())->render('[click](javascript:alert(1))');

        self::assertStringNotContainsString('javascript:', $html);
    }

    public function testItUsesAnInjectedConverter(): void
    {
        $rendered = $this->createStub(RenderedContentInterface::class);
        $rendered->method('getContent')->willReturn('<p>injected</p>');

        $converter = $this->createMock(ConverterInterface::class);
        $converter->expects(self::once())
            ->method('convert')
            ->with('hello')
            ->willReturn($rendered);

        $renderer = new MarkdownRenderer($converter);

        self::assertTrue($renderer->isAvailable());
        self::assertSame('<p>injected</p>', $renderer->render('hello'));
    }
}
