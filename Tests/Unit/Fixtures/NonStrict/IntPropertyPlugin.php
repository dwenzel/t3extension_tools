<?php

// No strict types: consuming packages may omit the declaration.

namespace DWenzel\T3extensionTools\Tests\Unit\Fixtures\NonStrict;

use DWenzel\T3extensionTools\Configuration\PluginConfigurationTrait;
use DWenzel\T3extensionTools\Configuration\PluginRegistrationInterface;
use DWenzel\T3extensionTools\Configuration\PluginRegistrationTrait;

class IntPropertyPlugin implements PluginRegistrationInterface
{
    use PluginConfigurationTrait;
    use PluginRegistrationTrait;

    /** @var int */
    protected $extensionName = 1;
    /** @var int */
    protected $pluginName = 2;
    /** @var int */
    protected $pluginType = 3;
    /** @var array<string, string> */
    protected $controllerActions = [];
    /** @var array<string, string> */
    protected $nonCacheableControllerActions = [];
    /** @var int */
    protected $pluginTitle = 4;
    /** @var int */
    protected $pluginDescription = 5;
    /** @var int */
    protected $pluginIcon = 6;
    /** @var int */
    protected $pluginGroup = 7;
    /** @var int */
    protected $flexForm = 8;
}
