<?php

declare(strict_types=1);

namespace DWenzel\T3extensionTools\Service;

use DWenzel\T3extensionTools\Configuration\InvalidConfigurationException;
use DWenzel\T3extensionTools\Configuration\PluginRegistrationInterface;
use Psr\Log\LoggerInterface;

/**
 * Class PluginRegistrationService
 *
 * Registers plugins for usage as content element.
 */
class PluginRegistrationService
{
    use PluginProcessorTrait;

    protected PluginRegistrar $registrar;
    protected PluginTypeResolver $pluginTypeResolver;

    /**
     * @param iterable<PluginRegistrationInterface|class-string> $plugins
     */
    public function __construct(
        protected iterable $plugins,
        ?PluginRegistrar $registrar = null,
        protected ?LoggerInterface $logger = null,
        ?PluginTypeResolver $pluginTypeResolver = null,
    ) {
        $this->registrar = $registrar ?? new PluginRegistrar();
        $this->pluginTypeResolver = $pluginTypeResolver ?? new PluginTypeResolver();
    }

    /**
     * Register all plugins.
     * This method is used in EXT:t3extension_tools/Configuration/TCA/Overrides/tt_content.php
     * You must not call it in your extension.
     * For each plugin a class implementing the PluginRegistrationInterface must exist.
     * A plugin with a type that TYPO3 does not support is skipped and an
     * error is logged, as PluginConfigurationService does not configure it.
     */
    public function registerPlugins(): void
    {
        $this->processPlugins(
            $this->plugins,
            function (PluginRegistrationInterface $plugin): void {
                try {
                    $this->pluginTypeResolver->resolvePluginType($plugin);
                } catch (InvalidConfigurationException $exception) {
                    $this->logger?->error(
                        'Plugin is not registered. ' . $exception->getMessage(),
                        ['plugin' => $plugin::class, 'code' => $exception->getCode()]
                    );
                    return;
                }
                $this->registrar->register($plugin);
            },
            PluginRegistrationInterface::class
        );
    }
}
