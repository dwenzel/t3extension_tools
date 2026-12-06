<?php

declare(strict_types=1);

namespace DWenzel\T3extensionTools\Service;

use DWenzel\T3extensionTools\Configuration\InvalidConfigurationException;
use DWenzel\T3extensionTools\Configuration\PluginConfigurationInterface;
use TYPO3\CMS\Core\Information\Typo3Version;
use TYPO3\CMS\Extbase\Utility\ExtensionUtility;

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

/**
 * Plugin types supported by the installed TYPO3 version.
 *
 * TYPO3 throws an exception from ExtensionUtility::configurePlugin() for an
 * unsupported plugin type. That would stop TYPO3 from booting, so plugins
 * are checked before they are configured or registered.
 */
class PluginTypeResolver
{
    /**
     * Plugin subtype "list_type", deprecated in TYPO3 13, removed in TYPO3 14
     */
    public const PLUGIN_TYPE_LIST = 'list_type';

    public function __construct(
        private readonly ?Typo3Version $typo3Version = null,
    ) {}

    /**
     * "list_type" is deprecated in TYPO3 13 (TYPO3 triggers the deprecation)
     * and not supported anymore in TYPO3 14.
     *
     * @return list<string>
     */
    public function getAllowedPluginTypes(): array
    {
        if (($this->typo3Version ?? new Typo3Version())->getMajorVersion() >= 14) {
            return [ExtensionUtility::PLUGIN_TYPE_CONTENT_ELEMENT];
        }

        return [ExtensionUtility::PLUGIN_TYPE_CONTENT_ELEMENT, self::PLUGIN_TYPE_LIST];
    }

    /**
     * Returns the type to configure the plugin with. An empty type
     * means "CType" (content element) in all TYPO3 versions.
     *
     * @throws InvalidConfigurationException If the type is not supported
     */
    public function resolvePluginType(PluginConfigurationInterface $plugin): string
    {
        $type = $plugin->getPluginType();
        if ($type === '') {
            return ExtensionUtility::PLUGIN_TYPE_CONTENT_ELEMENT;
        }
        $allowedTypes = $this->getAllowedPluginTypes();
        if (in_array($type, $allowedTypes, true)) {
            return $type;
        }

        throw new InvalidConfigurationException(
            sprintf(
                'Plugin type "%s" of %s is not supported. Allowed values: "%s"',
                $type,
                $plugin::class,
                implode('", "', $allowedTypes)
            ),
            1796515202
        );
    }
}
