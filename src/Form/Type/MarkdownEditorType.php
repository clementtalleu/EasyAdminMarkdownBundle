<?php

declare(strict_types=1);

namespace ClementTalleu\EasyAdminMarkdownBundle\Form\Type;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Form\FormView;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * Renders a textarea enhanced with the EasyMDE Markdown editor.
 *
 * The EasyMDE configuration and the initial number of rows are forwarded to the
 * view as "data-*" attributes, so the (framework-agnostic) JavaScript can read
 * them when it initializes the editor.
 *
 * @author Clément Talleu <https://github.com/clementtalleu>
 *
 * @extends AbstractType<mixed>
 */
final class MarkdownEditorType extends AbstractType
{
    /**
     * CSS class used by the JavaScript to locate the textareas to enhance.
     */
    public const CONTENT_CSS_CLASS = 'ea-markdown-editor-content';

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'easymde_config' => [],
            'num_of_rows' => null,
        ]);

        $resolver->setAllowedTypes('easymde_config', 'array');
        $resolver->setAllowedTypes('num_of_rows', ['null', 'int']);
    }

    public function buildView(FormView $view, FormInterface $form, array $options): void
    {
        $attr = $view->vars['attr'];
        $attr = \is_array($attr) ? $attr : [];

        $existingClass = isset($attr['class']) && \is_string($attr['class']) ? $attr['class'] : '';

        $attr['class'] = trim($existingClass.' '.self::CONTENT_CSS_CLASS);
        $attr['data-ea-markdown-editor-config'] = json_encode((object) $options['easymde_config'], \JSON_THROW_ON_ERROR);

        if (null !== $options['num_of_rows']) {
            $attr['data-ea-markdown-editor-num-of-rows'] = $options['num_of_rows'];
        }

        $view->vars['attr'] = $attr;
    }

    public function getParent(): string
    {
        return TextareaType::class;
    }

    public function getBlockPrefix(): string
    {
        return 'ea_markdown_editor';
    }
}
