<?php

declare(strict_types=1);

namespace DWenzel\T3extensionTools\Service;

use DWenzel\T3extensionTools\Configuration\PluginConfigurationInterface;
use DWenzel\T3extensionTools\Configuration\PluginRegistrationInterface;
use Psr\Log\LoggerInterface;
use TYPO3\CMS\Core\Package\Exception\UnknownPackageException;
use TYPO3\CMS\Core\SingletonInterface;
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
 * Class YamlPluginRegistrationService
 *
 * This class registers TYPO3 plugins from YAML configuration files.
 *
 * configurePlugins() (ext_localconf.php) and registerPlugins()
 * (TCA/Overrides) use the same instance. The YAML files are scanned and
 * parsed once per instance and the result is reused.
 */
readonly class YamlPluginRegistrationService implements SingletonInterface
{
    private PluginConfigurationRuntimeCache $runtimeCache;

    public function __construct(
        private PluginConfigurationScanner $scanner,
        private PluginConfigurationParser $parser,
        private ?LoggerInterface $logger = null,
        private PluginRegistrar $registrar = new PluginRegistrar(),
    ) {
        $this->runtimeCache = new PluginConfigurationRuntimeCache();
    }

    /**
     * Configure all plugins from YAML files
     */
    public function configurePlugins(): void
    {
        $pluginConfigurations = $this->getPluginConfigurations();

        foreach ($pluginConfigurations as $config) {
            ExtensionUtility::configurePlugin(
                $config->getExtensionName(),
                $config->getPluginName(),
                $config->getControllerActions(),
                $config->getNonCacheableControllerActions(),
                $config->getPluginType()
            );
        }
    }

    /**
     * Register all plugins from YAML files. If the FlexForm of a plugin is
     * ignored (see PluginRegistrar::ignoresFlexForm()), a warning naming
     * the file is logged.
     */
    public function registerPlugins(): void
    {
        $pluginConfigurations = $this->getPluginConfigurations();

        foreach ($pluginConfigurations as $source => $config) {
            if (!$config instanceof PluginRegistrationInterface) {
                continue;
            }
            if ($this->registrar->ignoresFlexForm($config)) {
                $this->logFlexFormIgnored($config, $source);
            }
            $this->registrar->register($config);
        }
    }

    /**
     * Names the file if known. Subclasses may return a list from
     * findAndParsePluginConfigurations(), then the plugin type is named.
     */
    private function logFlexFormIgnored(PluginRegistrationInterface $config, int|string $source): void
    {
        if (is_string($source)) {
            $this->logger?->warning(
                sprintf(PluginRegistrar::MESSAGE_FLEX_FORM_IGNORED, 'plugin file ' . $source),
                ['path' => $source]
            );
            return;
        }
        $this->logger?->warning(
            sprintf(PluginRegistrar::MESSAGE_FLEX_FORM_IGNORED, 'plugin ' . get_debug_type($config)),
            ['plugin' => get_debug_type($config)]
        );
    }

    /**
     * Plugin configurations from YAML files, found and parsed only once
     *
     * @return PluginConfigurationInterface[]|PluginRegistrationInterface[]
     */
    private function getPluginConfigurations(): array
    {
        return $this->runtimeCache->remember($this->findAndParsePluginConfigurations(...));
    }

    /**
     * Find and parse all plugin configurations from YAML files
     *
     * @return PluginConfigurationInterface[]|PluginRegistrationInterface[] Array of objects implementing PluginConfigurationInterface, keyed by file path
     */
    protected function findAndParsePluginConfigurations(): array
    {
        $pluginConfigurations = [];
        $extensionsWithPlugins = $this->scanner->findExtensionsWithPluginConfigurations();

        foreach ($extensionsWithPlugins as $extensionKey => $pluginFiles) {
            foreach ($pluginFiles as $fileName) {
                try {
                    $filePath = $this->scanner->getPluginConfigurationPath($extensionKey, $fileName);
                    $pluginConfig = $this->parser->parseFile($filePath);
                    $pluginConfigurations[$filePath] = $pluginConfig;
                } catch (\Exception|UnknownPackageException $e) {
                    $this->logger?->error(
                        'Error parsing plugin configuration file.',
                        [
                            'exception' => $e->getMessage(),
                            'extension' => $extensionKey,
                            'file' => $fileName,
                        ]
                    );
                }
            }
        }

        return $pluginConfigurations;
    }
}
