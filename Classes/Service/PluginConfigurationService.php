<?php

declare(strict_types=1);

namespace DWenzel\T3extensionTools\Service;

use DWenzel\T3extensionTools\Configuration\InvalidConfigurationException;
use DWenzel\T3extensionTools\Configuration\PluginConfigurationInterface;
use Psr\Log\LoggerInterface;
use TYPO3\CMS\Extbase\Utility\ExtensionUtility;

/***************************************************************
 *  Copyright notice
 *
 *  (c) 2025 Dirk Wenzel <wenzel@cps-it.de>
 *  All rights reserved
 *
 * The GNU General Public License can be found at
 * http://www.gnu.org/copyleft/gpl.html.
 * A copy is found in the text file GPL.txt and important notices to the license
 * from the author is found in LICENSE.txt distributed with these scripts.
 * This script is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 * This copyright notice MUST APPEAR in all copies of the script!
 ***************************************************************/

/**
 * Class PluginConfigurationService
 *
 * This class is responsible for configuring plugins in the CMS.
 */
class PluginConfigurationService
{
    use PluginProcessorTrait;

    /**
     * Not promoted and nullable: subclasses with their own constructor
     * which do not call parent::__construct() keep working.
     */
    protected ?LoggerInterface $logger = null;
    protected ?PluginTypeResolver $pluginTypeResolver = null;

    /**
     * @param iterable<PluginConfigurationInterface> $plugins
     */
    public function __construct(
        protected iterable $plugins,
        ?LoggerInterface $logger = null,
        ?PluginTypeResolver $pluginTypeResolver = null,
    ) {
        $this->logger = $logger;
        $this->pluginTypeResolver = $pluginTypeResolver;
    }

    /**
     * Configure all plugins
     * This method is called in EXT:t3extension_tools/ext_localconf.php
     * You must not call it in your extension
     *
     * For each plugin a class implementing the PluginConfigurationInterface must exist.
     * A plugin without type is configured as content element (CType). A
     * plugin with a type that TYPO3 does not support is skipped and an error
     * is logged, PluginRegistrationService skips it as well.
     */
    public function configurePlugins(): void
    {
        $this->processPlugins(
            $this->plugins,
            function (PluginConfigurationInterface $plugin): void {
                try {
                    $pluginType = $this->getPluginTypeResolver()->resolvePluginType($plugin);
                } catch (InvalidConfigurationException $exception) {
                    $this->logger?->error(
                        'Plugin is not configured. ' . $exception->getMessage(),
                        ['plugin' => $plugin::class, 'code' => $exception->getCode()]
                    );
                    return;
                }
                ExtensionUtility::configurePlugin(
                    $plugin->getExtensionName(),
                    $plugin->getPluginName(),
                    $plugin->getControllerActions(),
                    $plugin->getNonCacheableControllerActions(),
                    $pluginType,
                );
            },
            PluginConfigurationInterface::class
        );
    }

    private function getPluginTypeResolver(): PluginTypeResolver
    {
        return $this->pluginTypeResolver ??= new PluginTypeResolver();
    }
}
