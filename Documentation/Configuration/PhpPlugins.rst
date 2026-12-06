..  _configuration-php-plugins:

================================
Class-Based Plugin Configuration
================================

This document describes how to configure and register TYPO3 plugins using PHP
classes.

..  _configuration-php-plugins-overview:

Overview
========

The traditional approach to configure and register TYPO3 plugins is to create
PHP classes that implement specific interfaces provided by this extension.

..  _configuration-php-plugins-basic:

Basic Plugin Configuration
==========================

To configure a plugin, create a class that implements the
``PluginConfigurationInterface``:

..  code-block:: php
    :caption: EXT:my_extension/Classes/Configuration/MyPluginConfiguration.php

    <?php

    namespace MyVendor\MyExtension\Configuration;

    use DWenzel\T3extensionTools\Configuration\PluginConfigurationInterface;
    use DWenzel\T3extensionTools\Configuration\PluginConfigurationTrait;
    use MyVendor\MyExtension\Controller\MyController;
    use TYPO3\CMS\Extbase\Utility\ExtensionUtility;

    class MyPluginConfiguration implements PluginConfigurationInterface
    {
        use PluginConfigurationTrait;

        protected string $extensionName = 'MyExtension';
        protected string $pluginName = 'MyPlugin';
        protected string $pluginType = ExtensionUtility::PLUGIN_TYPE_CONTENT_ELEMENT;

        protected array $controllerActions = [
            MyController::class => 'list,show,search',
        ];

        protected array $nonCacheableControllerActions = [
            MyController::class => 'search',
        ];
    }

``PluginConfigurationTrait`` returns the properties ``extensionName``,
``pluginName``, ``pluginType``, ``controllerActions`` and
``nonCacheableControllerActions``. All of them must be declared, use an empty
array if no action is non-cacheable.

Set ``pluginType`` explicitly to
``ExtensionUtility::PLUGIN_TYPE_CONTENT_ELEMENT`` (``CType``), see
:ref:`configuration-php-plugins-type`.

..  _configuration-php-plugins-registration:

Plugin Registration for Backend
===============================

If you want your plugin to appear in the TYPO3 backend, implement the
``PluginRegistrationInterface``:

..  code-block:: php
    :caption: EXT:my_extension/Classes/Configuration/MyPluginRegistration.php

    <?php

    namespace MyVendor\MyExtension\Configuration;

    use DWenzel\T3extensionTools\Configuration\PluginConfigurationTrait;
    use DWenzel\T3extensionTools\Configuration\PluginRegistrationInterface;
    use DWenzel\T3extensionTools\Configuration\PluginRegistrationTrait;
    use MyVendor\MyExtension\Controller\MyController;
    use TYPO3\CMS\Extbase\Utility\ExtensionUtility;

    class MyPluginRegistration implements PluginRegistrationInterface
    {
        use PluginConfigurationTrait;
        use PluginRegistrationTrait;

        protected string $extensionName = 'MyExtension';
        protected string $pluginName = 'MyPlugin';
        protected string $pluginType = ExtensionUtility::PLUGIN_TYPE_CONTENT_ELEMENT;

        protected array $controllerActions = [
            MyController::class => 'list,show,search',
        ];

        protected array $nonCacheableControllerActions = [
            MyController::class => 'search',
        ];

        // Registration properties
        protected string $pluginTitle = 'My Plugin Title';
        protected string $pluginDescription = 'Description for my plugin';
        protected string $pluginIcon = 'EXT:my_extension/Resources/Public/Icons/Plugin.svg';
        protected string $pluginGroup = 'MyExtension';
        protected string $flexForm = 'FILE:EXT:my_extension/Configuration/FlexForms/MyPlugin.xml';
    }

..  _configuration-php-plugins-properties:

Configuration Properties
========================

Basic Configuration
-------------------

..  list-table::
    :header-rows: 1

    *   - Property
        - Description

    *   - ``extensionName``
        - The extension name (CamelCase)

    *   - ``pluginName``
        - The plugin name (CamelCase)

    *   - ``pluginType``
        - The plugin type: ``ExtensionUtility::PLUGIN_TYPE_CONTENT_ELEMENT``
          (``CType``), see :ref:`configuration-php-plugins-type`

    *   - ``controllerActions``
        - Array mapping fully qualified controller class names to
          comma-separated action lists (action names without the ``Action``
          suffix)

    *   - ``nonCacheableControllerActions``
        - Array mapping fully qualified controller class names to
          comma-separated non-cacheable action lists (may be empty)

..  _configuration-php-plugins-type:

Plugin type
-----------

``PluginConfigurationService`` passes the value of ``getPluginType()`` to
``ExtensionUtility::configurePlugin()`` without checking it.
``PluginConfigurationTrait::getPluginType()`` returns the property
``pluginType`` as a string; there is no default value. TYPO3 accepts the same
values as for the ``type`` of YAML plugins (see
:ref:`configuration-yaml-plugins-type`):

*   ``CType`` (``ExtensionUtility::PLUGIN_TYPE_CONTENT_ELEMENT``): the plugin
    is a content element. Use this value in TYPO3 13.4 and 14.
*   ``list_type``: only in TYPO3 13.4, deprecated there; TYPO3 14 throws an
    exception. The constant ``ExtensionUtility::PLUGIN_TYPE_PLUGIN`` does not
    exist in TYPO3 14.
*   Any other value, including an empty string, makes TYPO3 throw an
    exception while :file:`ext_localconf.php` is loaded, so TYPO3 cannot boot.

``PluginRegistrationService`` does not pass ``pluginType`` to TYPO3. TYPO3 14
adds every plugin as a content element (``CType``). TYPO3 13.4 uses the type
that ``configurePlugin()`` stored for the plugin, and ``list_type`` if the
plugin is not configured.

Registration Configuration
--------------------------

..  list-table::
    :header-rows: 1

    *   - Property
        - Description

    *   - ``pluginTitle``
        - The title shown in the backend (can be a language reference)

    *   - ``pluginDescription``
        - The description shown in the backend (can be a language reference)

    *   - ``pluginIcon``
        - Icon identifier or path for the plugin

    *   - ``pluginGroup``
        - Plugin group in the content element wizard

    *   - ``flexForm``
        - Path to a FlexForm configuration file

..  _configuration-php-plugins-services:

Using the Configuration Classes
===============================

The services of this extension receive the plugin classes through service
tags. Tag your classes in the :file:`Services.yaml` file of your extension:

*   ``t3extensionTools.pluginConfiguration``: the
    ``PluginConfigurationService`` configures the plugin for Extbase
    (``ExtensionUtility::configurePlugin()``).
*   ``t3extensionTools.pluginRegistration``: the
    ``PluginRegistrationService`` registers the plugin in the backend
    (``ExtensionUtility::registerPlugin()``) and adds its FlexForm.

A class implementing ``PluginRegistrationInterface`` needs both tags, the
registration tag alone does not configure the plugin for the frontend:

..  code-block:: yaml
    :caption: EXT:my_extension/Configuration/Services.yaml

    services:
      _defaults:
        autowire: true
        autoconfigure: true
        public: false

      MyVendor\MyExtension\Configuration\MyPluginConfiguration:
        tags:
          - name: 't3extensionTools.pluginConfiguration'

      MyVendor\MyExtension\Configuration\MyPluginRegistration:
        tags:
          - name: 't3extensionTools.pluginConfiguration'
          - name: 't3extensionTools.pluginRegistration'

The functional test ``Tests/Functional/Service/PluginRegistrationTest.php``
covers this pattern with the fixture extension ``test_plugins``
(``Tests/Functional/Fixtures/Extensions/test_plugins/``).

..  _configuration-php-plugins-benefits:

Benefits of Class-Based Configuration
=====================================

*   Full PHP functionality and flexibility
*   Type hinting and IDE support
*   Ability to inherit and extend configurations
*   Integration with Dependency Injection

See Also
========

*   :ref:`YAML-based Plugin Configuration <configuration-yaml-plugins>` for a
    simpler approach
