<?php

declare(strict_types=1);

namespace ClementTalleu\EasyAdminMarkdownBundle\Demo;

use ClementTalleu\EasyAdminMarkdownBundle\ClementTalleuEasyAdminMarkdownBundle;
use Doctrine\Bundle\DoctrineBundle\DoctrineBundle;
use EasyCorp\Bundle\EasyAdminBundle\EasyAdminBundle;
use Symfony\Bundle\FrameworkBundle\FrameworkBundle;
use Symfony\Bundle\FrameworkBundle\Kernel\MicroKernelTrait;
use Symfony\Bundle\SecurityBundle\SecurityBundle;
use Symfony\Bundle\TwigBundle\TwigBundle;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\UX\TwigComponent\TwigComponentBundle;
use Twig\Extra\TwigExtraBundle\TwigExtraBundle;
use Symfony\Component\HttpKernel\Kernel as BaseKernel;
use Symfony\Component\Routing\Loader\Configurator\RoutingConfigurator;

final class Kernel extends BaseKernel
{
    use MicroKernelTrait;

    public function registerBundles(): iterable
    {
        return [
            new FrameworkBundle(),
            new TwigBundle(),
            new TwigExtraBundle(),
            new TwigComponentBundle(),
            new SecurityBundle(),
            new DoctrineBundle(),
            new EasyAdminBundle(),
            new ClementTalleuEasyAdminMarkdownBundle(),
        ];
    }

    public function getProjectDir(): string
    {
        return \dirname(__DIR__);
    }

    protected function configureContainer(ContainerConfigurator $container): void
    {
        $container->extension('framework', [
            'secret' => 'demo',
            'http_method_override' => false,
            'handle_all_throwables' => true,
            'session' => [
                'handler_id' => null,
                'cookie_secure' => 'auto',
                'cookie_samesite' => 'lax',
                'storage_factory_id' => 'session.storage.factory.native',
            ],
            'asset_mapper' => [
                'paths' => ['assets/'],
            ],
            'router' => ['utf8' => true],
        ]);

        $container->extension('twig', [
            'default_path' => '%kernel.project_dir%/templates',
        ]);

        // Enable anonymous Twig component resolution (EasyAdmin relies on it for
        // its "ea:" components). In a regular app the Flex recipe sets this.
        $container->extension('twig_component', [
            'anonymous_template_directory' => 'components/',
        ]);

        $container->extension('doctrine', [
            'dbal' => [
                'driver' => 'pdo_sqlite',
                'url' => 'sqlite:///%kernel.project_dir%/var/data.db',
            ],
            'orm' => [
                'auto_generate_proxy_classes' => true,
                'controller_resolver' => ['auto_mapping' => false],
                'mappings' => [
                    'Demo' => [
                        'type' => 'attribute',
                        'dir' => '%kernel.project_dir%/src/Entity',
                        'prefix' => 'ClementTalleu\\EasyAdminMarkdownBundle\\Demo\\Entity',
                        'is_bundle' => false,
                    ],
                ],
            ],
        ]);

        $container->extension('security', [
            'firewalls' => [
                'main' => ['security' => false],
            ],
        ]);

        $services = $container->services();
        $services->defaults()->autowire()->autoconfigure();
        $services->load('ClementTalleu\\EasyAdminMarkdownBundle\\Demo\\Controller\\', __DIR__.'/Controller/');
    }

    protected function configureRoutes(RoutingConfigurator $routes): void
    {
        $routes->import('.', 'easyadmin.routes');
    }
}
