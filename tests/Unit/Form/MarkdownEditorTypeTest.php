<?php

declare(strict_types=1);

namespace ClementTalleu\EasyAdminMarkdownBundle\Tests\Unit\Form;

use ClementTalleu\EasyAdminMarkdownBundle\Form\Type\MarkdownEditorType;
use Symfony\Component\Form\FormView;
use Symfony\Component\Form\Test\TypeTestCase;

final class MarkdownEditorTypeTest extends TypeTestCase
{
    public function testItIsRenderedAsATextarea(): void
    {
        $view = $this->factory->create(MarkdownEditorType::class)->createView();

        $blockPrefixes = $view->vars['block_prefixes'];
        self::assertIsArray($blockPrefixes);
        self::assertContains('textarea', $blockPrefixes);
        self::assertContains('ea_markdown_editor', $blockPrefixes);
    }

    public function testDefaultsAddTheMarkerClassAndEmptyConfig(): void
    {
        $view = $this->factory->create(MarkdownEditorType::class)->createView();
        $attr = $this->attributes($view);

        self::assertIsString($attr['class']);
        self::assertStringContainsString('ea-markdown-editor-content', $attr['class']);
        self::assertSame('{}', $attr['data-ea-markdown-editor-config']);
        self::assertArrayNotHasKey('data-ea-markdown-editor-num-of-rows', $attr);
    }

    public function testConfigIsForwardedAsJsonDataAttribute(): void
    {
        $view = $this->factory->create(MarkdownEditorType::class, null, [
            'easymde_config' => ['hideIcons' => ['guide'], 'tabSize' => 4],
        ])->createView();
        $attr = $this->attributes($view);

        self::assertIsString($attr['data-ea-markdown-editor-config']);
        self::assertJsonStringEqualsJsonString(
            '{"hideIcons":["guide"],"tabSize":4}',
            $attr['data-ea-markdown-editor-config'],
        );
    }

    public function testNumOfRowsIsForwardedAsDataAttribute(): void
    {
        $view = $this->factory->create(MarkdownEditorType::class, null, [
            'num_of_rows' => 12,
        ])->createView();
        $attr = $this->attributes($view);

        self::assertSame(12, $attr['data-ea-markdown-editor-num-of-rows']);
    }

    public function testItPreservesAUserProvidedCssClass(): void
    {
        $view = $this->factory->create(MarkdownEditorType::class, null, [
            'attr' => ['class' => 'my-custom-class'],
        ])->createView();
        $attr = $this->attributes($view);

        self::assertIsString($attr['class']);
        self::assertStringContainsString('my-custom-class', $attr['class']);
        self::assertStringContainsString('ea-markdown-editor-content', $attr['class']);
    }

    /**
     * @return array<array-key, mixed>
     */
    private function attributes(FormView $view): array
    {
        $attr = $view->vars['attr'];
        self::assertIsArray($attr);

        return $attr;
    }
}
