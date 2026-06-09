<?php

declare(strict_types=1);

namespace ClementTalleu\EasyAdminMarkdownBundle\Tests\Functional;

use ClementTalleu\EasyAdminMarkdownBundle\ClementTalleuEasyAdminMarkdownBundle;
use ClementTalleu\EasyAdminMarkdownBundle\Form\Type\MarkdownEditorType;
use ClementTalleu\EasyAdminMarkdownBundle\Renderer\MarkdownRendererInterface;
use ClementTalleu\EasyAdminMarkdownBundle\Tests\Application\Kernel;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\AssetMapper\AssetMapperInterface;
use Symfony\Component\Form\FormFactoryInterface;
use Twig\Environment;

final class BundleIntegrationTest extends KernelTestCase
{
    protected static function getKernelClass(): string
    {
        return Kernel::class;
    }

    protected function tearDown(): void
    {
        parent::tearDown();

        // Booting the kernel registers an exception handler that is not removed
        // on shutdown; restore it so PHPUnit doesn't flag the test as risky.
        restore_exception_handler();
    }

    public function testTheContainerCompilesWithTheBundleEnabled(): void
    {
        self::bootKernel();

        self::assertTrue(self::getContainer()->has(MarkdownRendererInterface::class));
    }

    public function testTheTwigFilterRendersMarkdownAsHtml(): void
    {
        self::bootKernel();

        /** @var Environment $twig */
        $twig = self::getContainer()->get('test.twig');
        $html = $twig->createTemplate('{{ "# Hello"|ea_markdown_to_html }}')->render();

        self::assertStringContainsString('<h1>Hello</h1>', $html);
    }

    public function testTheTwigFilterDoesNotDoubleEscapeItsSafeHtml(): void
    {
        self::bootKernel();

        /** @var Environment $twig */
        $twig = self::getContainer()->get('test.twig');
        $html = $twig->createTemplate('{{ "**bold**"|ea_markdown_to_html }}')->render();

        self::assertStringContainsString('<strong>bold</strong>', $html);
    }

    public function testTheFormTypeRendersATextareaWithTheExpectedDataAttributes(): void
    {
        self::bootKernel();

        /** @var FormFactoryInterface $formFactory */
        $formFactory = self::getContainer()->get('test.form_factory');
        $view = $formFactory->create(MarkdownEditorType::class, null, [
            'num_of_rows' => 8,
            'easymde_config' => ['tabSize' => 2],
        ])->createView();

        $attr = $view->vars['attr'];
        self::assertIsArray($attr);
        self::assertIsString($attr['class']);
        self::assertStringContainsString('ea-markdown-editor-content', $attr['class']);
        self::assertSame(8, $attr['data-ea-markdown-editor-num-of-rows']);
        self::assertIsString($attr['data-ea-markdown-editor-config']);
        self::assertJsonStringEqualsJsonString('{"tabSize":2}', $attr['data-ea-markdown-editor-config']);
    }

    public function testTheBundleRegistersItsAssetMapperPath(): void
    {
        self::bootKernel();

        /** @var AssetMapperInterface $assetMapper */
        $assetMapper = self::getContainer()->get('test.asset_mapper');
        $asset = $assetMapper->getAsset(ClementTalleuEasyAdminMarkdownBundle::ASSET_MAPPER_NAMESPACE.'/markdown-editor.js');

        self::assertNotNull($asset, 'The bundle JavaScript asset should be discoverable through AssetMapper.');
    }
}
