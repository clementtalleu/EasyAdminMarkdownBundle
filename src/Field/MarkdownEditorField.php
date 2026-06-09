<?php

declare(strict_types=1);

namespace ClementTalleu\EasyAdminMarkdownBundle\Field;

use ClementTalleu\EasyAdminMarkdownBundle\Form\Type\MarkdownEditorType;
use EasyCorp\Bundle\EasyAdminBundle\Config\Asset;
use EasyCorp\Bundle\EasyAdminBundle\Contracts\Field\FieldInterface;
use EasyCorp\Bundle\EasyAdminBundle\Field\FieldTrait;
use Symfony\Contracts\Translation\TranslatableInterface;

/**
 * A Markdown editor field for EasyAdmin, powered by EasyMDE.
 *
 * It mimics the built-in {@see \EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField}
 * but renders a Markdown editor (EasyMDE) instead of the Trix WYSIWYG editor.
 *
 * @author Clément Talleu <https://github.com/clementtalleu>
 */
final class MarkdownEditorField implements FieldInterface
{
    use FieldTrait;

    public const OPTION_NUM_OF_ROWS = 'numOfRows';
    public const OPTION_EASYMDE_CONFIG = 'easyMdeConfig';
    public const OPTION_RENDER_AS_HTML = 'renderAsHtml';

    /**
     * Logical path (in the AssetMapper) of the bundle's JavaScript entrypoint.
     *
     * It is loaded as an ES module so that it can resolve the "easymde" bare
     * import from the application's importmap. EasyAdmin does not render
     * field-level AssetMapper entries on form pages, so the module is added as a
     * regular (module) JS file instead.
     */
    public const JS_ASSET = '@clementtalleu/easyadmin-markdown-bundle/markdown-editor.js';

    /**
     * Logical path of the bundle's stylesheet (EasyAdmin integration + the
     * styling of the rendered Markdown on the "detail" page).
     */
    public const CSS_ASSET = '@clementtalleu/easyadmin-markdown-bundle/markdown-editor.css';

    public static function new(string $propertyName, TranslatableInterface|string|bool|null $label = null): self
    {
        return (new self())
            ->setProperty($propertyName)
            ->setLabel($label)
            ->setTemplatePath('@ClementTalleuEasyAdminMarkdown/crud/field/markdown_editor.html.twig')
            ->setFormType(MarkdownEditorType::class)
            ->addCssClass('field-markdown-editor')
            ->addJsFiles(Asset::new(self::JS_ASSET)->onlyOnForms()->htmlAttr('type', 'module'))
            ->addCssFiles(Asset::new(self::CSS_ASSET))
            ->setDefaultColumns('col-md-9 col-xxl-7')
            ->setCustomOption(self::OPTION_NUM_OF_ROWS, null)
            ->setCustomOption(self::OPTION_EASYMDE_CONFIG, null)
            ->setCustomOption(self::OPTION_RENDER_AS_HTML, null);
    }

    /**
     * Sets the height (in rows) of the editor when its content is empty.
     */
    public function setNumOfRows(int $rows): self
    {
        if ($rows < 1) {
            throw new \InvalidArgumentException(\sprintf('The argument of the "%s()" method must be 1 or higher (%d given).', __METHOD__, $rows));
        }

        $this->setCustomOption(self::OPTION_NUM_OF_ROWS, $rows);
        $this->setFormTypeOption('num_of_rows', $rows);

        return $this;
    }

    /**
     * Overrides the default EasyMDE configuration with the given options.
     *
     * The array is JSON-encoded and forwarded to the EasyMDE constructor on the
     * client side. See https://github.com/Ionaru/easy-markdown-editor#configuration.
     *
     * @param array<string, mixed> $config
     */
    public function setEasyMdeConfig(array $config): self
    {
        $this->setCustomOption(self::OPTION_EASYMDE_CONFIG, $config);
        $this->setFormTypeOption('easymde_config', $config);

        return $this;
    }

    /**
     * Whether the Markdown content is rendered as HTML on the "detail" page.
     *
     * When left unset (the default), the content is rendered as HTML if the
     * "league/commonmark" package is installed, and as plain text otherwise.
     */
    public function renderAsHtml(bool $render = true): self
    {
        $this->setCustomOption(self::OPTION_RENDER_AS_HTML, $render);

        return $this;
    }
}
