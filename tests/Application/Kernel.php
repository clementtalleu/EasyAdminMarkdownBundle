<?php

declare(strict_types=1);

namespace ClementTalleu\EasyAdminMarkdownBundle\Tests\Application;

use ClementTalleu\EasyAdminMarkdownBundle\ClementTalleuEasyAdminMarkdownBundle;
use Symfony\Bundle\FrameworkBundle\FrameworkBundle;
use Symfony\Bundle\FrameworkBundle\Kernel\MicroKernelTrait;
use Symfony\Bundle\TwigBundle\TwigBundle;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\HttpKernel\Kernel as BaseKernel;

/**
 * Minimal application kernel used to functionally test the bundle's service
 * wiring (DI, Twig filter, form type and AssetMapper path registration).
 */
final class Kernel extends BaseKernel
{
    use MicroKernelTrait;

    public function registerBundles(): iterable
    {
        return [
            new FrameworkBundle(),
            new TwigBundle(),
            new ClementTalleuEasyAdminMarkdownBundle(),
        ];
    }

    public function getProjectDir(): string
    {
        return __DIR__;
    }

    public function getCacheDir(): string
    {
        return sys_get_temp_dir().'/clementtalleu_easyadmin_markdown/cache/'.$this->environment;
    }

    public function getLogDir(): string
    {
        return sys_get_temp_dir().'/clementtalleu_easyadmin_markdown/log';
    }

    protected function configureContainer(ContainerConfigurator $container): void
    {
        $container->extension('framework', [
            'secret' => 'test',
            'test' => true,
            'http_method_override' => false,
            'handle_all_throwables' => true,
            'form' => true,
            'asset_mapper' => [
                'paths' => [],
            ],
        ]);

        $container->extension('twig', [
            'strict_variables' => true,
        ]);

        // Expose a few framework services as public aliases so the functional
        // tests can fetch them from the test container (they are private and
        // would otherwise be inlined away in such a minimal application).
        $services = $container->services();
        $services->alias('test.form_factory', 'form.factory')->public();
        $services->alias('test.asset_mapper', 'asset_mapper')->public();
        $services->alias('test.twig', 'twig')->public();
    }
}
