<?php

declare(strict_types=1);

namespace App;

use Symfony\Bundle\FrameworkBundle\Kernel\MicroKernelTrait;
use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\HttpKernel\Kernel as BaseKernel;

class Kernel extends BaseKernel implements CompilerPassInterface
{
    use MicroKernelTrait;

    /**
     * Exposes the UX Icons aliases (configured under "ux_icons.aliases") as the "app.icon_aliases" parameter.
     */
    public function process(ContainerBuilder $container): void
    {
        /** @var array<string, string> $aliases */
        $aliases = $container->getDefinition('.ux_icons.icon_renderer')->getArgument(2);

        $container->setParameter('app.icon_aliases', array_keys($aliases));
    }

    /**
     * @return list<string> An array of allowed values for APP_ENV
     */
    private function getAllowedEnvs(): array
    {
        return ['prod', 'dev', 'test'];
    }
}
