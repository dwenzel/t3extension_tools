<?php

declare(strict_types=1);

namespace DWenzel\T3extensionTools\Configuration;

use DWenzel\T3extensionTools\Utility\TypeConversion;

/**
 * Scalar property values are converted to string, as they were before
 * strict types were declared.
 */
trait PluginConfigurationTrait
{
    public function getExtensionName(): string
    {
        return TypeConversion::scalarToString($this->extensionName);
    }

    public function getPluginName(): string
    {
        return TypeConversion::scalarToString($this->pluginName);
    }

    public function getPluginType(): string
    {
        return TypeConversion::scalarToString($this->pluginType);
    }

    public function getNonCacheableControllerActions(): array
    {
        return $this->nonCacheableControllerActions;
    }

    public function getControllerActions(): array
    {
        return $this->controllerActions;
    }
}
