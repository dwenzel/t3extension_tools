<?php

declare(strict_types=1);

namespace DWenzel\T3extensionTools\TestPlugins\Plugin;

/**
 * Plugin defined by a PHP class with an unsupported plugin type:
 * it is neither configured nor registered, TYPO3 boots anyway.
 */
class PhpInvalidTypePlugin extends PhpListPlugin
{
    protected string $pluginName = 'PhpInvalidType';
    protected string $pluginType = 'unknown';
    protected string $pluginTitle = 'PHP plugin with invalid type';
    protected string $pluginDescription = 'Plugin defined by a PHP class with invalid type';
}
