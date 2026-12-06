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

An empty ``pluginType`` means ``CType`` (content element), see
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
          (``CType``) or an empty string, see
          :ref:`configuration-php-plugins-type`

    *   - ``controllerActions``
        - Array mapping fully qualified controller class names to actions
          (action names without the ``Action`` suffix), either as a
          comma-separated string or as a list of strings. Type:
          ``array<string, string|string[]>``, as accepted by
          ``ExtensionUtility::configurePlugin()``

    *   - ``nonCacheableControllerActions``
        - Same format as ``controllerActions``. Lists the non-cacheable
          actions (may be empty)

..  _configuration-php-plugins-type:

Plugin type
-----------

``PluginConfigurationService`` and ``PluginRegistrationService`` check the
value of ``getPluginType()`` before they pass a plugin to TYPO3. They accept
the same values as the parser accepts for the ``type`` of YAML plugins (see
:ref:`configuration-yaml-plugins-type`), and in addition an empty string. The
comparison is case-sensitive.

..  list-table::
    :header-rows: 1

    *   - ``pluginType``
        - TYPO3 13.4
        - TYPO3 14

    *   - ``CType`` (``ExtensionUtility::PLUGIN_TYPE_CONTENT_ELEMENT``)
        - Content element
        - Content element
    *   - Empty string
        - Content element (``CType``)
        - Content element (``CType``)
    *   - ``list_type``
        - Plugin of the content element ``list``; TYPO3 logs a deprecation.
          A FlexForm is ignored, see :ref:`configuration-php-plugins-flexform`
        - Rejected, the plugin is skipped
    *   - Any other value
        - Rejected, the plugin is skipped
        - Rejected, the plugin is skipped

``PluginConfigurationTrait::getPluginType()`` returns the property
``pluginType`` as a string. The property must be declared like the other
properties; an empty string means ``CType`` in both TYPO3 versions. Before
version 7.1, TYPO3 threw an exception for an empty type while
:file:`ext_localconf.php` was loaded.

A rejected plugin is neither configured for Extbase nor registered in the
backend, so no content type without a configured plugin remains. The other
plugins are processed and TYPO3 boots. Each service logs an error with the
plugin class, the type and the allowed values (code 1796515202), for
example:

..  code-block:: text

    Plugin is not configured. Plugin type "list_type" of
    MyVendor\MyExtension\Configuration\MyPluginRegistration is not
    supported. Allowed values: "CType"

The message starts with ``Plugin is not configured.`` (logger channel
``DWenzel\T3extensionTools\Service\PluginConfigurationService``) or with
``Plugin is not registered.`` (logger channel
``DWenzel\T3extensionTools\Service\PluginRegistrationService``). TYPO3
builds :file:`ext_localconf.php` and TCA once and caches them, so the errors
are logged when the caches are built, not on every request.

Set ``pluginType`` to ``CType`` or leave it empty. ``list_type`` plugins are
deprecated in TYPO3 13 and removed in TYPO3 14. The constant
``ExtensionUtility::PLUGIN_TYPE_PLUGIN`` does not exist in TYPO3 14.

..  _configuration-php-plugins-flexform:

FlexForm and plugin type
~~~~~~~~~~~~~~~~~~~~~~~~

FlexForms need content element (``CType``) plugins. In TYPO3 13.4 the
FlexForm is added to the record type of the plugin, which is its ``CType``.
A ``list_type`` plugin uses the record type ``list``, so TYPO3 would not show
its FlexForm. There is no registration path for ``list_type`` FlexForms.

For a plugin class with ``pluginType`` ``list_type`` and a non-empty
``getFlexForm()``, the FlexForm is ignored. The plugin is configured and
registered as before and keeps working. ``PluginRegistrationService`` logs a
warning with the plugin class, for example:

..  code-block:: text

    FlexForm of plugin MyVendor\MyExtension\Configuration\MyPluginRegistration
    is ignored. FlexForms need content element (CType) plugins, the plugin
    type is "list_type".

To keep the FlexForm, change the plugin to a content element plugin
(``CType``, or no type) and migrate the existing content elements from
``CType`` ``list`` and ``list_type`` to the new ``CType``. TYPO3 provides
the base class ``TYPO3\CMS\Install\Updates\AbstractListTypeToCTypeUpdate``
for such an upgrade wizard (TYPO3 13.4; in TYPO3 14 it is
``TYPO3\CMS\Core\Upgrades\AbstractListTypeToCTypeUpdate``).
In TYPO3 14 a ``list_type`` plugin is rejected because of its type, see
above.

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
        - Path to a FlexForm configuration file. Needs a content element
          (``CType``) plugin, see :ref:`configuration-php-plugins-flexform`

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
