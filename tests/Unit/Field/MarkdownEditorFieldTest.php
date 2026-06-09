<?php

declare(strict_types=1);

namespace ClementTalleu\EasyAdminMarkdownBundle\Tests\Unit\Field;

use ClementTalleu\EasyAdminMarkdownBundle\Field\MarkdownEditorField;
use ClementTalleu\EasyAdminMarkdownBundle\Form\Type\MarkdownEditorType;
use PHPUnit\Framework\TestCase;

final class MarkdownEditorFieldTest extends TestCase
{
    public function testDefaultOptions(): void
    {
        $dto = MarkdownEditorField::new('content')->getAsDto();

        self::assertSame(MarkdownEditorType::class, $dto->getFormType());
        self::assertStringContainsString('field-markdown-editor', $dto->getCssClass());
        self::assertSame('@ClementTalleuEasyAdminMarkdown/crud/field/markdown_editor.html.twig', $dto->getTemplatePath());
        self::assertSame('col-md-9 col-xxl-7', $dto->getDefaultColumns());
        self::assertNull($dto->getCustomOption(MarkdownEditorField::OPTION_NUM_OF_ROWS));
        self::assertNull($dto->getCustomOption(MarkdownEditorField::OPTION_EASYMDE_CONFIG));
        self::assertNull($dto->getCustomOption(MarkdownEditorField::OPTION_RENDER_AS_HTML));
    }

    public function testNewSetsTheProperty(): void
    {
        $dto = MarkdownEditorField::new('content')->getAsDto();

        self::assertSame('content', $dto->getProperty());
    }

    public function testNewRegistersTheJavaScriptModuleOnlyOnForms(): void
    {
        $dto = MarkdownEditorField::new('content')->getAsDto();

        $jsAssets = array_values($dto->getAssets()->getJsAssets());
        self::assertCount(1, $jsAssets);

        $asset = $jsAssets[0];
        self::assertSame(MarkdownEditorField::JS_ASSET, $asset->getValue());
        self::assertSame(['type' => 'module'], $asset->getHtmlAttributes());

        // onlyOnForms() => loaded on the "new" and "edit" pages, not index/detail.
        self::assertTrue($asset->getLoadedOn()->has('new'));
        self::assertTrue($asset->getLoadedOn()->has('edit'));
        self::assertFalse($asset->getLoadedOn()->has('index'));
        self::assertFalse($asset->getLoadedOn()->has('detail'));
    }

    public function testNewRegistersTheStylesheetOnEveryPage(): void
    {
        $dto = MarkdownEditorField::new('content')->getAsDto();

        $cssAssets = array_values($dto->getAssets()->getCssAssets());
        self::assertCount(1, $cssAssets);

        $asset = $cssAssets[0];
        self::assertSame(MarkdownEditorField::CSS_ASSET, $asset->getValue());
        // The stylesheet also styles the rendered Markdown on the detail page.
        self::assertTrue($asset->getLoadedOn()->has('detail'));
        self::assertTrue($asset->getLoadedOn()->has('edit'));
    }

    public function testSetNumOfRows(): void
    {
        $dto = MarkdownEditorField::new('content')->setNumOfRows(15)->getAsDto();

        self::assertSame(15, $dto->getCustomOption(MarkdownEditorField::OPTION_NUM_OF_ROWS));
        self::assertSame(15, $dto->getFormTypeOption('num_of_rows'));
    }

    public function testSetNumOfRowsThrowsExceptionForZeroOrNegative(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        MarkdownEditorField::new('content')->setNumOfRows(0);
    }

    public function testSetEasyMdeConfig(): void
    {
        $config = ['hideIcons' => ['guide'], 'tabSize' => 4];

        $dto = MarkdownEditorField::new('content')->setEasyMdeConfig($config)->getAsDto();

        self::assertSame($config, $dto->getCustomOption(MarkdownEditorField::OPTION_EASYMDE_CONFIG));
        self::assertSame($config, $dto->getFormTypeOption('easymde_config'));
    }

    public function testSetEasyMdeConfigWithEmptyArray(): void
    {
        $dto = MarkdownEditorField::new('content')->setEasyMdeConfig([])->getAsDto();

        self::assertSame([], $dto->getCustomOption(MarkdownEditorField::OPTION_EASYMDE_CONFIG));
    }

    public function testRenderAsHtml(): void
    {
        $dto = MarkdownEditorField::new('content')->renderAsHtml(false)->getAsDto();

        self::assertFalse($dto->getCustomOption(MarkdownEditorField::OPTION_RENDER_AS_HTML));
    }

    public function testRenderAsHtmlDefaultsToTrue(): void
    {
        $dto = MarkdownEditorField::new('content')->renderAsHtml()->getAsDto();

        self::assertTrue($dto->getCustomOption(MarkdownEditorField::OPTION_RENDER_AS_HTML));
    }

    public function testFluentInterface(): void
    {
        $field = MarkdownEditorField::new('content');

        self::assertSame($field, $field->setNumOfRows(10));
        self::assertSame($field, $field->setEasyMdeConfig([]));
        self::assertSame($field, $field->renderAsHtml());
    }
}
