..  _developer-plugin-classes:

==============
Plugin Classes
==============

A plugin can be defined by a PHP class. Its properties, the traits, the
plugin type, the FlexForm and the service tags are described in
:ref:`configuration-php-plugins`. This page describes how the classes are
collected and processed.

..  _developer-plugin-classes-collection:

How the classes are collected
=============================

The :file:`Configuration/Services.yaml` of this extension passes all services
with a tag to the two services as a ``!tagged_iterator``:

..  example-source: Configuration/Services.yaml

..  code-block:: yaml
    :caption: EXT:t3extension_tools/Configuration/Services.yaml (excerpt)

    DWenzel\T3extensionTools\Service\PluginConfigurationService:
      public: true
      arguments:
        - !tagged_iterator t3extensionTools.pluginConfiguration
    DWenzel\T3extensionTools\Service\PluginRegistrationService:
      public: true
      arguments:
        - !tagged_iterator t3extensionTools.pluginRegistration

*   ``PluginConfigurationService::configurePlugins()`` is called in the
    :file:`ext_localconf.php` of this extension. It passes each plugin with
    the tag ``t3extensionTools.pluginConfiguration`` to
    ``ExtensionUtility::configurePlugin()``.
*   ``PluginRegistrationService::registerPlugins()`` is called in
    :file:`Configuration/TCA/Overrides/tt_content.php` of this extension. It
    registers each plugin with the tag ``t3extensionTools.pluginRegistration``
    as content type, including its FlexForm.

Do not call these methods in your extension. TYPO3 caches the result of
:file:`ext_localconf.php` and TCA, so a new or changed plugin class takes
effect after the caches are flushed.

The plugins are the service instances built by the container. A plugin class
may therefore have constructor arguments, which are autowired as usual. A
service with the tag that does not implement ``PluginConfigurationInterface``
or ``PluginRegistrationInterface`` is skipped without notice. A plugin with
an unsupported type is skipped and an error is logged, see
:ref:`configuration-php-plugins-type`.

The tags are not added by autoconfiguration: add them to each plugin class
in the :file:`Configuration/Services.yaml` of your extension. A class
implementing ``PluginRegistrationInterface`` needs both tags.

..  _developer-plugin-classes-example:

Example
=======

..  example-source: Tests/Functional/Fixtures/Extensions/test_plugins/Classes/Plugin/PhpListPlugin.php

..  code-block:: php
    :caption: Plugin class

    namespace DWenzel\T3extensionTools\TestPlugins\Plugin;

    use DWenzel\T3extensionTools\Configuration\PluginConfigurationTrait;
    use DWenzel\T3extensionTools\Configuration\PluginRegistrationInterface;
    use DWenzel\T3extensionTools\Configuration\PluginRegistrationTrait;
    use DWenzel\T3extensionTools\TestPlugins\Controller\ListController;
    use TYPO3\CMS\Core\Package\PackageManager;
    use TYPO3\CMS\Extbase\Utility\ExtensionUtility;

    /**
     * Plugin defined by a PHP class. The constructor dependency makes sure
     * the instance built by the container is used.
     */
    class PhpListPlugin implements PluginRegistrationInterface
    {
        use PluginConfigurationTrait;
        use PluginRegistrationTrait;

        protected string $extensionName = 'TestPlugins';
        protected string $pluginName = 'PhpList';
        protected string $pluginType = ExtensionUtility::PLUGIN_TYPE_CONTENT_ELEMENT;
        /** @var array<string, string> */
        protected array $controllerActions = [ListController::class => 'list,show'];
        /** @var array<string, string> */
        protected array $nonCacheableControllerActions = [ListController::class => 'show'];
        protected string $pluginTitle = 'PHP list plugin';
        protected string $pluginDescription = 'Plugin defined by a PHP class';
        protected string $pluginIcon = 'content-plugin';
        protected string $pluginGroup = 'plugins';
        protected string $flexForm = 'FILE:EXT:test_plugins/Configuration/FlexForms/List.xml';

        public function __construct(
            protected readonly PackageManager $packageManager,
        ) {}
    }

..  example-source: Tests/Functional/Fixtures/Extensions/test_plugins/Configuration/Services.yaml

..  code-block:: yaml
    :caption: Configuration/Services.yaml

    DWenzel\T3extensionTools\TestPlugins\Plugin\PhpListPlugin:
      tags:
        - name: 't3extensionTools.pluginConfiguration'
        - name: 't3extensionTools.pluginRegistration'

The plugin is configured for Extbase with the actions ``list`` and ``show``
(``show`` not cacheable) and registered as content type
``testplugins_phplist``. The functional test
``Tests/Functional/Service/PluginRegistrationTest.php`` covers this plugin.
