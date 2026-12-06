<?php

declare(strict_types=1);

namespace DWenzel\T3extensionTools\Tests\Unit\Fixtures\Plugin;

use DWenzel\T3extensionTools\Configuration\PluginConfigurationTrait;
use DWenzel\T3extensionTools\Configuration\PluginRegistrationInterface;
use DWenzel\T3extensionTools\Configuration\PluginRegistrationTrait;

/**
 * Plugin class with plugin type, name and FlexForm given to the constructor
 */
class TypedPlugin implements PluginRegistrationInterface
{
    use PluginConfigurationTrait;
    use PluginRegistrationTrait;

    protected string $extensionName = 'TestPlugins';
    /** @var array<string, string> */
    protected array $controllerActions = ['Vendor\\TestPlugins\\Controller\\ListController' => 'list'];
    /** @var array<string, string> */
    protected array $nonCacheableControllerActions = [];
    protected string $pluginTitle = 'Typed plugin';
    protected string $pluginDescription = '';
    protected string $pluginIcon = '';
    protected string $pluginGroup = '';

    public function __construct(
        protected string $pluginType = '',
        protected string $pluginName = 'Typed',
        protected string $flexForm = '',
    ) {}
}
