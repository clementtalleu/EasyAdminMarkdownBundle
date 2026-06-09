<?php

declare(strict_types=1);

namespace ClementTalleu\EasyAdminMarkdownBundle;

use Symfony\Component\AssetMapper\AssetMapperInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\HttpKernel\Bundle\AbstractBundle;

/**
 * @author Clément Talleu <https://github.com/clementtalleu>
 */
final class ClementTalleuEasyAdminMarkdownBundle extends AbstractBundle
{
    /**
     * The logical path under which the bundle's JavaScript/CSS assets are
     * exposed to AssetMapper.
     */
    public const ASSET_MAPPER_NAMESPACE = '@clementtalleu/easyadmin-markdown-bundle';

    /**
     * @param array<string, mixed> $config
     */
    public function loadExtension(array $config, ContainerConfigurator $container, ContainerBuilder $builder): void
    {
        $container->import(\dirname(__DIR__).'/config/services.php');
    }

    public function prependExtension(ContainerConfigurator $container, ContainerBuilder $builder): void
    {
        if (!$this->isAssetMapperAvailable($builder)) {
            return;
        }

        $builder->prependExtensionConfig('framework', [
            'asset_mapper' => [
                'paths' => [
                    \dirname(__DIR__).'/assets' => self::ASSET_MAPPER_NAMESPACE,
                ],
            ],
        ]);
    }

    private function isAssetMapperAvailable(ContainerBuilder $builder): bool
    {
        if (!interface_exists(AssetMapperInterface::class)) {
            return false;
        }

        // Only register the asset path when FrameworkBundle is installed, so the
        // "framework.asset_mapper" configuration node actually exists.
        /** @var array<string, mixed> $bundlesMetadata */
        $bundlesMetadata = $builder->getParameter('kernel.bundles_metadata');

        return isset($bundlesMetadata['FrameworkBundle']);
    }
}
