<?php

declare(strict_types=1);

namespace DWenzel\T3extensionTools\Configuration;

use DWenzel\T3extensionTools\Utility\TypeConversion;

/**
 * Scalar property values are converted to string, as they were before
 * strict types were declared.
 */
trait PluginRegistrationTrait
{
    public function getPluginTitle(): string
    {
        return TypeConversion::scalarToString($this->pluginTitle);
    }

    public function getPluginDescription(): string
    {
        return TypeConversion::scalarToString($this->pluginDescription);
    }

    public function getPluginIcon(): string
    {
        return TypeConversion::scalarToString($this->pluginIcon);
    }

    public function getPluginGroup(): string
    {
        return TypeConversion::scalarToString($this->pluginGroup);
    }

    public function getFlexForm(): string
    {
        return TypeConversion::scalarToString($this->flexForm);
    }
}
