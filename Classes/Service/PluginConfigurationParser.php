<?php

declare(strict_types=1);

namespace DWenzel\T3extensionTools\Service;

use DWenzel\T3extensionTools\Configuration\PluginConfigurationInterface;
use DWenzel\T3extensionTools\Configuration\PluginRegistrationInterface;
use Symfony\Component\Yaml\Yaml;
use TYPO3\CMS\Core\Information\Typo3Version;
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
 * Class PluginConfigurationParser
 *
 * This class parses YAML plugin configuration files.
 */
class PluginConfigurationParser
{
    /**
     * Plugin subtype "list_type", deprecated in TYPO3 13, removed in TYPO3 14
     */
    protected const PLUGIN_TYPE_LIST = 'list_type';

    /**
     * Not readonly and nullable: subclasses with their own constructor
     * which do not call parent::__construct() keep working.
     */
    private ?Typo3Version $typo3Version = null;

    /**
     * File currently parsed by parseFile(), used in error messages
     */
    private string $currentFilePath = '';

    public function __construct(?Typo3Version $typo3Version = null)
    {
        $this->typo3Version = $typo3Version;
    }

    /**
     * Parse a YAML plugin configuration file and return a plugin configuration object
     *
     * @param string $filePath The path to the YAML file
     * @return object An object implementing PluginConfigurationInterface and PluginRegistrationInterface
     * @throws \RuntimeException If the file is not valid or missing required fields
     */
    public function parseFile(string $filePath): object
    {
        if (!file_exists($filePath)) {
            throw new \RuntimeException(sprintf('Plugin configuration file not found: %s', $filePath), 8656676970);
        }

        $content = @file_get_contents($filePath);
        if ($content === false) {
            throw new \RuntimeException(sprintf('Plugin configuration file not readable: %s', $filePath), 1765032002);
        }
        $this->currentFilePath = $filePath;
        try {
            return $this->parseYaml($content);
        } finally {
            $this->currentFilePath = '';
        }
    }

    /**
     * Parse YAML content and return a plugin configuration object
     *
     * @param string $yamlContent The YAML content
     * @return object An object implementing PluginConfigurationInterface and PluginRegistrationInterface
     * @throws \RuntimeException If the content is not valid or missing required fields
     */
    public function parseYaml(string $yamlContent): object
    {
        $config = Yaml::parse($yamlContent);

        $this->validate($config);
        $this->validatePluginType($config['plugin']['type'] ?? null, $this->currentFilePath);
        $config = $this->normalizeNames($config, $this->currentFilePath);
        $this->validateControllerActions($config['plugin'], $this->currentFilePath);

        // Create anonymous class implementing the required interfaces
        return new class ($config) implements PluginConfigurationInterface, PluginRegistrationInterface {
            /** @var array<string, mixed> */
            protected array $config;
            protected string $extensionName;
            protected string $pluginName;
            protected string $pluginType;
            /** @var array<string, string|string[]> */
            protected array $controllerActions;
            /** @var array<string, string|string[]> */
            protected array $nonCacheableControllerActions;
            protected string $pluginTitle = '';
            protected string $pluginDescription = '';
            protected string $pluginIcon = '';
            protected string $pluginGroup = '';
            protected string $flexForm = '';

            /** @param array<string, mixed> $config */
            public function __construct(array $config)
            {
                $this->config = $config;
                $this->extensionName = $config['plugin']['extensionName'] ?? '';
                $this->pluginName = $config['plugin']['name'] ?? '';
                $this->pluginType = $config['plugin']['type'] ?? ExtensionUtility::PLUGIN_TYPE_CONTENT_ELEMENT;
                $this->controllerActions = $this->parseControllerActions($config['plugin']['controllerActions'] ?? []);
                $this->nonCacheableControllerActions = $this->parseControllerActions($config['plugin']['nonCacheableControllerActions'] ?? []);

                // Registration config (optional)
                if (isset($config['registration'])) {
                    $this->pluginTitle = (string)($config['registration']['title'] ?? '');
                    $this->pluginDescription = (string)($config['registration']['description'] ?? '');
                    $this->pluginIcon = (string)($config['registration']['icon'] ?? '');
                    $this->pluginGroup = (string)($config['registration']['group'] ?? '');
                    $this->flexForm = (string)($config['registration']['flexForm'] ?? '');
                }
            }

            /**
             * Values are passed on unchanged. validateControllerActions()
             * also lets other scalars and null through (alone or in a
             * list), which TYPO3 tolerates; they are not part of the
             * declared type.
             *
             * @param array<string, string|string[]> $actions
             * @return array<string, string|string[]>
             */
            protected function parseControllerActions(array $actions): array
            {
                $parsed = [];
                foreach ($actions as $controller => $actionList) {
                    $parsed[$controller] = $actionList;
                }
                return $parsed;
            }

            public function getExtensionName(): string
            {
                return $this->extensionName;
            }

            public function getPluginName(): string
            {
                return $this->pluginName;
            }

            public function getPluginType(): string
            {
                return $this->pluginType;
            }

            public function getControllerActions(): array
            {
                return $this->controllerActions;
            }

            public function getNonCacheableControllerActions(): array
            {
                return $this->nonCacheableControllerActions;
            }

            public function getPluginTitle(): string
            {
                return $this->pluginTitle;
            }

            public function getPluginDescription(): string
            {
                return $this->pluginDescription;
            }

            public function getPluginIcon(): string
            {
                return $this->pluginIcon;
            }

            public function getPluginGroup(): string
            {
                return $this->pluginGroup;
            }

            public function getFlexForm(): string
            {
                return $this->flexForm;
            }
        };
    }

    /**
     * @throws \RuntimeException
     */
    protected function validate(mixed $config): void
    {
        if (!is_array($config) || !isset($config['plugin'])) {
            throw new \RuntimeException('Plugin configuration must contain a "plugin" section', 7068134753);
        }
        if (!is_array($config['plugin'])) {
            throw new \RuntimeException('The "plugin" section must be a map', 1763200001);
        }
        foreach (['extensionName', 'name'] as $key) {
            if (!is_string($config['plugin'][$key] ?? null) || trim($config['plugin'][$key]) === '') {
                throw new \RuntimeException(sprintf('"plugin.%s" must be a non-empty string', $key), 1763200002);
            }
        }
        foreach (['type'] as $key) {
            if (isset($config['plugin'][$key]) && !is_string($config['plugin'][$key])) {
                throw new \RuntimeException(sprintf('"plugin.%s" must be a string', $key), 1763200003);
            }
        }
        foreach (['controllerActions', 'nonCacheableControllerActions'] as $key) {
            if (isset($config['plugin'][$key]) && !is_array($config['plugin'][$key])) {
                throw new \RuntimeException(sprintf('"plugin.%s" must be a map of controller class => actions', $key), 1763200004);
            }
        }
        if (isset($config['registration']) && !is_array($config['registration'])) {
            throw new \RuntimeException('The "registration" section must be a map', 1763200005);
        }
        foreach (['title', 'description', 'icon', 'group', 'flexForm'] as $key) {
            // scalar values (e.g. a year as title) are converted to string
            if (isset($config['registration'][$key]) && !is_scalar($config['registration'][$key])) {
                throw new \RuntimeException(sprintf('"registration.%s" must be a string', $key), 1765032001);
            }
        }
    }

    /**
     * Trims "plugin.extensionName" and "plugin.name". TYPO3 checks both with
     * empty() in ExtensionUtility::configurePlugin() and registerPlugin()
     * and throws for "0" (codes 1239891990 and 1239891988). That would stop
     * TYPO3 from booting, so "0" is rejected here.
     *
     * @param array<string, mixed> $config
     * @return array<string, mixed>
     * @throws \RuntimeException
     */
    private function normalizeNames(array $config, string $source): array
    {
        foreach (['extensionName', 'name'] as $key) {
            if (!is_string($config['plugin'][$key] ?? null)) {
                continue;
            }
            $value = trim($config['plugin'][$key]);
            if ($value === '0') {
                throw new \RuntimeException(
                    sprintf('"plugin.%s" must not be "0"%s: TYPO3 treats it as empty', $key, $this->describeSource($source)),
                    1796573861
                );
            }
            $config['plugin'][$key] = $value;
        }

        return $config;
    }

    /**
     * Keys must be controller class names. Whether the class exists is not
     * checked. TYPO3 casts scalar values to string and splits them at
     * commas, and keeps arrays as they are; empty actions have no effect.
     * Only arrays containing arrays are rejected, they cannot be used as
     * action names.
     *
     * @param array<array-key, mixed> $plugin
     * @throws \RuntimeException
     */
    private function validateControllerActions(array $plugin, string $source): void
    {
        foreach (['controllerActions', 'nonCacheableControllerActions'] as $key) {
            if (!is_array($plugin[$key] ?? null)) {
                continue;
            }
            foreach ($plugin[$key] as $controller => $actions) {
                if (!is_string($controller) || trim($controller) === '') {
                    throw new \RuntimeException(
                        sprintf(
                            '"plugin.%s" must have controller class names as keys, found "%s"%s',
                            $key,
                            $controller,
                            $this->describeSource($source)
                        ),
                        1796573862
                    );
                }
                if (!$this->isValidActionList($actions)) {
                    throw new \RuntimeException(
                        sprintf(
                            '"plugin.%s.%s" must be a string or a list of strings, found a nested list or map%s',
                            $key,
                            $controller,
                            $this->describeSource($source)
                        ),
                        1796573863
                    );
                }
            }
        }
    }

    private function isValidActionList(mixed $actions): bool
    {
        if (!is_array($actions)) {
            return $actions === null || is_scalar($actions);
        }
        foreach ($actions as $action) {
            if ($action !== null && !is_scalar($action)) {
                return false;
            }
        }

        return true;
    }

    private function describeSource(string $source): string
    {
        return $source !== '' ? ' in ' . $source : '';
    }

    /**
     * TYPO3 throws an exception from ExtensionUtility::configurePlugin() for
     * an unsupported plugin type. That would stop TYPO3 from booting, so the
     * type is rejected here and the file is skipped like other invalid files.
     *
     * @throws \RuntimeException
     */
    private function validatePluginType(?string $type, string $source): void
    {
        if ($type === null) {
            return;
        }
        $allowedTypes = $this->getAllowedPluginTypes();
        if (in_array($type, $allowedTypes, true)) {
            return;
        }
        throw new \RuntimeException(
            sprintf(
                '"plugin.type" "%s" is not supported%s. Allowed values: "%s"',
                $type,
                $this->describeSource($source),
                implode('", "', $allowedTypes)
            ),
            1796515201
        );
    }

    /**
     * @see PluginTypeResolver::getAllowedPluginTypes()
     *
     * @return list<string>
     */
    protected function getAllowedPluginTypes(): array
    {
        return (new PluginTypeResolver($this->getTypo3Version()))->getAllowedPluginTypes();
    }

    private function getTypo3Version(): Typo3Version
    {
        return $this->typo3Version ??= new Typo3Version();
    }
}
