<?php

declare(strict_types=1);

namespace DWenzel\T3extensionTools\Service;

/***************************************************************
 *  Copyright notice
 *
 *  (c) 2026 Dirk Wenzel <wenzel@cps-it.de>
 *  All rights reserved
 *
 * The GNU General Public License can be found at
 * http://www.gnu.org/copyleft/gpl.html.
 * This script is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 * This copyright notice MUST APPEAR in all copies of the script!
 ***************************************************************/

use DWenzel\T3extensionTools\Configuration\PluginConfigurationInterface;
use DWenzel\T3extensionTools\Configuration\PluginRegistrationInterface;

/**
 * Keeps the plugin configurations parsed from YAML files for the lifetime
 * of a YamlPluginRegistrationService instance. That class is readonly and
 * cannot hold mutable state itself.
 *
 * @internal
 */
final class PluginConfigurationRuntimeCache
{
    /**
     * @var PluginConfigurationInterface[]|PluginRegistrationInterface[]|null
     */
    private ?array $pluginConfigurations = null;

    /**
     * Returns the cached plugin configurations. Calls $find only if
     * nothing is cached yet.
     *
     * @param \Closure(): (PluginConfigurationInterface[]|PluginRegistrationInterface[]) $find
     * @return PluginConfigurationInterface[]|PluginRegistrationInterface[]
     */
    public function remember(\Closure $find): array
    {
        return $this->pluginConfigurations ??= $find();
    }
}
