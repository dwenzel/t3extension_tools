<?php

declare(strict_types=1);

namespace DWenzel\T3extensionTools\TestPlugins\Plugin;

/**
 * Plugin defined by a PHP class with plugin type "list_type" and a
 * FlexForm. TYPO3 13: the plugin is configured and registered, the FlexForm
 * is ignored and a warning is logged. TYPO3 14: the plugin type is rejected.
 */
class PhpListTypeFlexFormPlugin extends PhpListPlugin
{
    protected string $pluginName = 'PhpListTypeFlexForm';
    protected string $pluginType = 'list_type';
    protected string $pluginTitle = 'PHP list_type plugin with FlexForm';
    protected string $pluginDescription = 'Plugin defined by a PHP class with list_type and FlexForm';
}
