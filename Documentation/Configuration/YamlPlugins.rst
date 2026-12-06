..  _configuration-yaml-plugins:

==============================
Plugin Configuration with YAML
==============================

This document describes how to configure and register TYPO3 plugins using YAML
files instead of PHP classes.

..  note::
    Any parsing errors or issues with YAML configuration files will be logged
    using TYPO3's standard logging system.

    For the traditional class-based approach, see
    :ref:`Class-Based Plugin Configuration <configuration-php-plugins>`.

..  _configuration-yaml-plugins-overview:

Overview
========

Plugin configuration files should be placed in your extension's
:file:`Configuration/Plugins` directory. The
``YamlPluginRegistrationService`` will automatically discover these files and
use them to configure and register your plugins.

..  _configuration-yaml-plugins-file-structure:

File Structure
==============

Each plugin configuration file should be named descriptively (e.g.,
:file:`EventList.yaml`) and follow this format:

..  code-block:: yaml
    :caption: EXT:my_extension/Configuration/Plugins/EventList.yaml

    # Basic plugin configuration (required)
    plugin:
      # Extension key (required)
      extensionName: 'MyExtension'

      # Plugin name (required) - used as identifier
      name: 'EventList'

      # Plugin type (optional, defaults to content element)
      # Possible values:
      # - 'CType'
      #  (TYPO3\CMS\Extbase\Utility\ExtensionUtility::PLUGIN_TYPE_CONTENT_ELEMENT)
      # - 'list_type'
      #  (TYPO3\CMS\Extbase\Utility\ExtensionUtility::PLUGIN_TYPE_PLUGIN)
      type: 'CType'

      # Controller actions (required)
      # Format: fully qualified controller class name => comma-separated list of
      # actions without 'Action' suffix
      controllerActions:
        MyVendor\MyExtensionName\Controller\EventController: 'list,show,search'
        Category: 'list'

      # Non-cacheable controller actions (optional)
      # Format: same as controllerActions
      nonCacheableControllerActions:
          MyVendor\MyExtensionName\Controller\EventController: 'search'

    # Plugin registration
    # (optional, only needed if the plugin should appear in the backend)
    registration:
      # Plugin title shown in the backend (required for registration)
      title: 'LLL:EXT:my_extension/Resources/Private/Language/locallang.xlf:plugin.event_list.title'

      # Plugin description shown in the backend (optional)
      description: 'LLL:EXT:my_extension/Resources/Private/Language/locallang.xlf:plugin.event_list.description'

      # Plugin icon, referring to an icon identifier (required for registration)
      icon: 'ext-myextension-event-list'

      # Plugin group in the New Content Element Wizard (optional)
      # If omitted, the plugin will appear in the "plugins" tab
      group: 'MyExtension'

      # Path to a FlexForm configuration file (optional)
      # If provided, this FlexForm will be used for the plugin configuration
      flexForm: 'FILE:EXT:my_extension/Configuration/FlexForms/EventList.xml'

    # Additional configuration (optional)
    advanced:
      # Custom wizard items (optional)
      # Allows defining custom wizard items for the plugin
      wizardItems:
        - id: 'myextension-event-list'
          title: 'LLL:EXT:my_extension/Resources/Private/Language/locallang.xlf:wizard.event_list.title'
          description: 'LLL:EXT:my_extension/Resources/Private/Language/locallang.xlf:wizard.event_list.description'
          iconIdentifier: 'ext-myextension-event-list'
          tt_content_defValues:
            CType: 'list_type'
            list_type: 'myextension_eventlist'

..  _configuration-yaml-plugins-sections:

Configuration Sections
======================

..  _configuration-yaml-plugins-section-plugin:

plugin (required)
-----------------

The ``plugin`` section contains the basic configuration for your plugin:

..  list-table::
    :header-rows: 1

    *   - Field
        - Type
        - Required
        - Description

    *   - ``extensionName``
        - string
        - Yes
        - The extension name (usually your extension key in CamelCase)

    *   - ``name``
        - string
        - Yes
        - The plugin name (used as identifier)

    *   - ``type``
        - string
        - No
        - Plugin type, either ``'CType'`` (content element) or
          ``'list_type'`` (plugin)

    *   - ``controllerActions``
        - object
        - Yes
        - Map of controller names to comma-separated action lists

    *   - ``nonCacheableControllerActions``
        - object
        - No
        - Map of controller names to comma-separated non-cacheable action
          lists

..  _configuration-yaml-plugins-section-registration:

registration (optional)
-----------------------

The ``registration`` section is used to register the plugin in the TYPO3
backend:

..  list-table::
    :header-rows: 1

    *   - Field
        - Type
        - Required
        - Description

    *   - ``title``
        - string
        - Yes
        - The title shown in the backend (can be a language reference)

    *   - ``description``
        - string
        - No
        - The description shown in the backend (can be a language reference)

    *   - ``icon``
        - string
        - Yes
        - Icon identifier for the plugin

    *   - ``group``
        - string
        - No
        - Plugin group in the content element wizard

    *   - ``flexForm``
        - string
        - No
        - Path to a FlexForm configuration file

..  _configuration-yaml-plugins-section-advanced:

advanced (optional)
-------------------

The ``advanced`` section contains additional configuration options:

..  list-table::
    :header-rows: 1

    *   - Field
        - Type
        - Required
        - Description

    *   - ``wizardItems``
        - array
        - No
        - Custom wizard items for the plugin

..  _configuration-yaml-plugins-usage:

Usage
=====

#.  Create a YAML file in your extension's :file:`Configuration/Plugins`
    directory
#.  Configure your plugin using the format described above
#.  The ``PluginConfigurationScanner`` will automatically discover and process
    these files

..  _configuration-yaml-plugins-benefits:

Benefits
========

*   Declarative configuration instead of imperative PHP classes
*   Easier to maintain and understand
*   Separation of configuration from code
*   No need to create PHP classes for simple plugin configuration
