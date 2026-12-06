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

    /**
     * Not promoted and nullable: subclasses with their own constructor
     * which do not call parent::__construct() keep working.
     */
    protected ?LoggerInterface $logger = null;
    protected ?PluginTypeResolver $pluginTypeResolver = null;

    /**
     * @param iterable<PluginRegistrationInterface|class-string> $plugins
     */
    public function __construct(
        protected iterable $plugins,
        ?PluginRegistrar $registrar = null,
        ?LoggerInterface $logger = null,
        ?PluginTypeResolver $pluginTypeResolver = null,
    ) {
        $this->registrar = $registrar ?? new PluginRegistrar();
        $this->logger = $logger;
        $this->pluginTypeResolver = $pluginTypeResolver;
    }

    /**
     * Register all plugins.
     * This method is used in EXT:t3extension_tools/Configuration/TCA/Overrides/tt_content.php
     * You must not call it in your extension.
     * For each plugin a class implementing the PluginRegistrationInterface must exist.
     * A plugin with a type that TYPO3 does not support is skipped and an
     * error is logged, as PluginConfigurationService does not configure it.
     * If the FlexForm of a plugin is ignored (see
     * PluginRegistrar::ignoresFlexForm()), a warning is logged.
     */
    public function registerPlugins(): void
    {
        $this->processPlugins(
            $this->plugins,
            function (PluginRegistrationInterface $plugin): void {
                try {
                    $this->getPluginTypeResolver()->resolvePluginType($plugin);
                } catch (InvalidConfigurationException $exception) {
                    $this->logger?->error(
                        'Plugin is not registered. ' . $exception->getMessage(),
                        ['plugin' => $plugin::class, 'code' => $exception->getCode()]
                    );
                    return;
                }
                if ($this->registrar->ignoresFlexForm($plugin)) {
                    $this->logger?->warning(
                        sprintf(PluginRegistrar::MESSAGE_FLEX_FORM_IGNORED, 'plugin ' . $plugin::class),
                        ['plugin' => $plugin::class]
                    );
                }
                $this->registrar->register($plugin);
            },
            PluginRegistrationInterface::class
        );
    }

    private function getPluginTypeResolver(): PluginTypeResolver
    {
        return $this->pluginTypeResolver ??= new PluginTypeResolver();
    }
}
