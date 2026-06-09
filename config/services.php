<?php

declare(strict_types=1);

use ClementTalleu\EasyAdminMarkdownBundle\Renderer\MarkdownRenderer;
use ClementTalleu\EasyAdminMarkdownBundle\Renderer\MarkdownRendererInterface;
use ClementTalleu\EasyAdminMarkdownBundle\Twig\MarkdownExtension;
use ClementTalleu\EasyAdminMarkdownBundle\Twig\MarkdownRuntime;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

use function Symfony\Component\DependencyInjection\Loader\Configurator\service;

/*
 * Services are declared explicitly (no autowiring/autoconfiguration) and kept
 * private, as recommended for reusable bundles. Internal service ids are
 * prefixed with a dot so they don't show up in "debug:container".
 */
return static function (ContainerConfigurator $container): void {
    $services = $container->services();

    $services
        ->set('.clementtalleu_easyadmin_markdown.renderer', MarkdownRenderer::class)
        ->alias(MarkdownRendererInterface::class, '.clementtalleu_easyadmin_markdown.renderer');

    $services
        ->set('.clementtalleu_easyadmin_markdown.twig.runtime', MarkdownRuntime::class)
        ->args([service('.clementtalleu_easyadmin_markdown.renderer')])
        ->tag('twig.runtime');

    $services
        ->set('.clementtalleu_easyadmin_markdown.twig.extension', MarkdownExtension::class)
        ->tag('twig.extension');
};
