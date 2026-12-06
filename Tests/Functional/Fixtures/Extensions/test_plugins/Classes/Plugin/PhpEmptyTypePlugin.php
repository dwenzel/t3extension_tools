<?php

declare(strict_types=1);

namespace DWenzel\T3extensionTools\TestPlugins\Plugin;

/**
 * Plugin defined by a PHP class without plugin type:
 * it is configured and registered as content element (CType).
 */
class PhpEmptyTypePlugin extends PhpListPlugin
{
    protected string $pluginName = 'PhpEmptyType';
    protected string $pluginType = '';
    protected string $pluginTitle = 'PHP plugin without type';
    protected string $pluginDescription = 'Plugin defined by a PHP class without type';
}
