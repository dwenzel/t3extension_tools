..  _configuration-yaml-plugins:

==============================
Plugin Configuration with YAML
==============================

This page describes how to configure and register Extbase plugins with YAML
files instead of PHP classes. It lists every key the parser
(``DWenzel\T3extensionTools\Service\PluginConfigurationParser``) reads.

..  seealso::
    For the class-based approach, see
    :ref:`Class-Based Plugin Configuration <configuration-php-plugins>`.

..  _configuration-yaml-plugins-overview:

Overview
========

Place one YAML file per plugin in the :file:`Configuration/Plugins` directory
of your extension.

*   All active packages are scanned.
*   Subdirectories of :file:`Configuration/Plugins` are included.
*   Only files ending in :file:`.yaml` are read. Files ending in :file:`.yml`
    are ignored.
*   Each file describes exactly one plugin.

Every file that passes validation is processed in two steps by the
``YamlPluginRegistrationService``. Both steps are triggered by this
extension; your extension needs no PHP code for them.

#.  **Configuration** (:file:`ext_localconf.php`): the plugin is passed to
    ``ExtensionUtility::configurePlugin()`` with ``extensionName``, ``name``,
    ``controllerActions``, ``nonCacheableControllerActions`` and ``type``.
#.  **Registration** (:file:`Configuration/TCA/Overrides/tt_content.php`): the
    plugin is passed to ``ExtensionUtility::registerPlugin()``, which adds it
    as a content element to the backend. This happens for every plugin, also
    when the file has no ``registration`` section. In that case the defaults
    listed in :ref:`configuration-yaml-plugins-section-registration` apply.

The plugin signature, which is also the ``CType`` value of the content
element, is built by TYPO3 from the extension name and the plugin name: the
extension name in UpperCamelCase (``my_extension`` becomes ``MyExtension``),
lowercased, an underscore, and the plugin name lowercased. The example below
results in ``myextension_eventlist``.

Registration is part of the TCA, which TYPO3 caches. Flush the caches after
adding or changing a plugin file.

..  _configuration-yaml-plugins-example:

Example
=======

..  code-block:: yaml
    :caption: EXT:my_extension/Configuration/Plugins/EventList.yaml

    plugin:
      extensionName: 'MyExtension'
      name: 'EventList'
      controllerActions:
        MyVendor\MyExtension\Controller\EventController: 'list,show,search'
        MyVendor\MyExtension\Controller\CategoryController:
          - 'list'
      nonCacheableControllerActions:
        MyVendor\MyExtension\Controller\EventController: 'search'

    registration:
      title: 'LLL:EXT:my_extension/Resources/Private/Language/locallang.xlf:plugin.event_list.title'
      description: 'LLL:EXT:my_extension/Resources/Private/Language/locallang.xlf:plugin.event_list.description'
      icon: 'ext-myextension-event-list'
      group: 'myextension'
      flexForm: 'FILE:EXT:my_extension/Configuration/FlexForms/EventList.xml'

A commented version of this file is shipped in
:file:`Resources/Private/Examples/Plugin/EventList.yaml`.

The minimal valid file contains only the two required keys:

..  code-block:: yaml
    :caption: EXT:my_extension/Configuration/Plugins/Minimal.yaml

    plugin:
      extensionName: 'MyExtension'
      name: 'Minimal'

A plugin without controller actions is registered, but cannot render
anything. In practice, ``controllerActions`` is always needed.

..  _configuration-yaml-plugins-sections:

Reference
=========

A file has two top-level sections, ``plugin`` (required) and ``registration``
(optional). Other top-level keys and unknown keys inside the sections are
ignored without a message.

..  _configuration-yaml-plugins-section-plugin:

plugin (required)
-----------------

..  list-table::
    :header-rows: 1
    :widths: 25 15 10 50

    *   - Key
        - Type
        - Required
        - Description

    *   - ``extensionName``
        - string
        - Yes
        - Extension name in UpperCamelCase (``MyExtension``) or extension key
          (``my_extension``). Leading and trailing whitespace is removed.
          Must not be empty or ``0``.

    *   - ``name``
        - string
        - Yes
        - Plugin name in UpperCamelCase, unique within the extension.
          Leading and trailing whitespace is removed. Must not be empty or
          ``0``.

    *   - ``type``
        - string
        - No
        - Plugin type. Default: ``CType`` (content element). See
          :ref:`configuration-yaml-plugins-type`.

    *   - ``controllerActions``
        - map
        - No (default: empty)
        - Fully qualified controller class name => actions. See
          :ref:`configuration-yaml-plugins-actions`.

    *   - ``nonCacheableControllerActions``
        - map
        - No (default: empty)
        - Same format as ``controllerActions``. Lists the actions that are
          not cached. The actions must also be listed in
          ``controllerActions``.

..  _configuration-yaml-plugins-actions:

Controller actions
~~~~~~~~~~~~~~~~~~

The keys of ``controllerActions`` and ``nonCacheableControllerActions`` are
fully qualified controller class names, for example
``MyVendor\MyExtension\Controller\EventController``. Short names such as
``Event`` are not resolved. The parser checks that each key is a non-empty
string, but not whether the class exists. A list instead of a map (for
example ``controllerActions: ['list']``) is rejected, because its keys are
numbers.

The value lists action names without the ``Action`` suffix, in one of two
forms:

*   a comma-separated string: ``'list,show'``
*   a list of strings: ``['list', 'show']``

Both forms can be mixed within one map. The parser passes the values to
TYPO3 unchanged; TYPO3 converts other scalar values to strings, splits
strings at commas and trims the parts. A list that contains a list or a map
(for example ``[['list']]``) is rejected.

Empty actions are accepted and have no effect: an empty string, ``~``
(null), an empty list, and empty entries such as in ``'list,'`` or
``['list', '']``. A controller without actions cannot be called.

The first action of the first controller in ``controllerActions`` is the
default action of the plugin.

..  _configuration-yaml-plugins-type:

Plugin type
~~~~~~~~~~~

The parser accepts only the values that the installed TYPO3 version
supports. The comparison is case-sensitive. A file with any other value is
skipped and the error is logged (code 1796515201, see
:ref:`configuration-yaml-plugins-validation`); the other files are
processed.

..  list-table::
    :header-rows: 1
    :widths: 20 40 40

    *   - Value
        - TYPO3 13.4
        - TYPO3 14
    *   - ``CType`` or no value
        - Content element
        - Content element
    *   - ``list_type``
        - Plugin of the content element ``list`` (``list_type`` field);
          TYPO3 logs a deprecation. A FlexForm is ignored and a warning is
          logged (see :ref:`configuration-yaml-plugins-flexform`).
        - Rejected, the file is skipped
    *   - Any other value
        - Rejected, the file is skipped
        - Rejected, the file is skipped

Omit ``type`` or set it to ``CType``. ``list_type`` plugins are deprecated
in TYPO3 13 and removed in TYPO3 14.

..  _configuration-yaml-plugins-section-registration:

registration (optional)
-----------------------

The ``registration`` section controls how the plugin appears in the backend.
All keys are optional. Scalar values are converted to strings: numbers to
their string form (``2024`` becomes ``'2024'``), ``true`` to ``'1'`` and
``false`` to an empty string. ``~`` (null) is treated like a missing key.
For ``title``, ``icon`` and ``group``, an empty string, ``'0'`` and
``false`` result in the default value.

..  list-table::
    :header-rows: 1
    :widths: 20 10 25 45

    *   - Key
        - Type
        - Default
        - Description

    *   - ``title``
        - string
        - plugin ``name``
        - Title in the backend. Can be an ``LLL:`` label reference.

    *   - ``description``
        - string
        - empty
        - Description in the new content element wizard. Can be an ``LLL:``
          label reference.

    *   - ``icon``
        - string
        - ``content-plugin``
        - Icon identifier.

    *   - ``group``
        - string
        - ``plugins``
        - Group in the new content element wizard and in the content type
          selector.

    *   - ``flexForm``
        - string
        - empty (no FlexForm)
        - FlexForm data structure: a file reference
          (``FILE:EXT:my_extension/Configuration/FlexForms/EventList.xml``)
          or the XML itself.

..  _configuration-yaml-plugins-flexform:

FlexForm
~~~~~~~~

If ``flexForm`` is set, the data structure is assigned to the plugin and a
tab with the field ``pi_flexform`` is added to the content element.

*   TYPO3 14: ``ExtensionUtility::registerPlugin()`` does both. TYPO3 adds the
    tab "Plugin" after the header fields.
*   TYPO3 13.4: the extension adds the tab "Configuration" after the
    palette that contains the ``subheader`` field (the header fields) and
    registers the data structure for the ``CType`` of the plugin.

FlexForms need content element (``CType``) plugins. A ``list_type`` plugin
uses the record type ``list``, so TYPO3 13.4 would not show its FlexForm,
and there is no registration path for it. For a file with
``type: 'list_type'`` and a non-empty ``flexForm``, the FlexForm is ignored.
The plugin is configured and registered as before and keeps working. A
warning with level ``warning`` naming the file is logged (logger channel
``DWenzel\T3extensionTools\Service\YamlPluginRegistrationService``):

..  code-block:: text

    FlexForm of plugin file /var/www/html/vendor/my-vendor/my-extension/Configuration/Plugins/EventList.yaml
    is ignored. FlexForms need content element (CType) plugins, the plugin
    type is "list_type".

To keep the FlexForm, change the plugin to a content element plugin
(``CType``, or no type) and migrate the existing content elements from
``CType`` ``list`` and ``list_type`` to the new ``CType``. TYPO3 provides
the base class ``TYPO3\CMS\Install\Updates\AbstractListTypeToCTypeUpdate``
for such an upgrade wizard (TYPO3 13.4; in TYPO3 14 it is
``TYPO3\CMS\Core\Upgrades\AbstractListTypeToCTypeUpdate``).

..  _configuration-yaml-plugins-validation:

Validation and errors
=====================

The parser checks the structure of a file before any value is used. A file
that fails is skipped; the other files are processed. The error is logged
with level ``error`` and the message ``Error parsing plugin configuration
file.``, together with the extension key, the file name and the exception
message. The logger channel is
``DWenzel\T3extensionTools\Service\YamlPluginRegistrationService``.

..  list-table::
    :header-rows: 1
    :widths: 50 15 35

    *   - Exception message
        - Code
        - Cause

    *   - ``Plugin configuration must contain a "plugin" section``
        - 7068134753
        - Empty file, the content is not a map, or ``plugin`` is missing or
          null

    *   - ``The "plugin" section must be a map``
        - 1763200001
        - ``plugin`` is a scalar. A list fails with code 1763200002,
          because the required keys are missing.

    *   - ``"plugin.extensionName" must be a non-empty string``
        - 1763200002
        - Missing, not a string, or empty after trimming

    *   - ``"plugin.name" must be a non-empty string``
        - 1763200002
        - Missing, not a string, or empty after trimming

    *   - ``"plugin.<key>" must not be "0" in <file>: TYPO3 treats it as
          empty``
        - 1796573861
        - ``extensionName`` or ``name`` is ``0`` after trimming. TYPO3 would
          throw an exception (1239891990 or 1239891988) while
          :file:`ext_localconf.php` is loaded.

    *   - ``"plugin.type" must be a string``
        - 1763200003
        - ``type`` is set, but not a string

    *   - ``"plugin.type" "<value>" is not supported in <file>. Allowed
          values: "CType", "list_type"`` (TYPO3 13.4) or ``... Allowed
          values: "CType"`` (TYPO3 14)
        - 1796515201
        - ``type`` is not supported by the installed TYPO3 version, see
          :ref:`configuration-yaml-plugins-type`

    *   - ``"plugin.controllerActions" must be a map of controller class =>
          actions``
        - 1763200004
        - ``controllerActions`` is set, but a scalar

    *   - ``"plugin.nonCacheableControllerActions" must be a map of
          controller class => actions``
        - 1763200004
        - ``nonCacheableControllerActions`` is set, but a scalar

    *   - ``"plugin.<key>" must have controller class names as keys, found
          "<controller>" in <file>``
        - 1796573862
        - A key of ``controllerActions`` or ``nonCacheableControllerActions``
          is a number (for example in a list) or an empty string, see
          :ref:`configuration-yaml-plugins-actions`

    *   - ``"plugin.<key>.<controller>" must be a string or a list of
          strings, found a nested list or map in <file>``
        - 1796573863
        - The actions of a controller contain a list or a map, see
          :ref:`configuration-yaml-plugins-actions`

    *   - ``The "registration" section must be a map``
        - 1763200005
        - ``registration`` is set, but a scalar

    *   - ``"registration.<key>" must be a string``
        - 1765032001
        - A ``registration`` value is a list or a map. Numbers and booleans
          are converted, see
          :ref:`configuration-yaml-plugins-section-registration`

    *   - YAML syntax error (``Symfony\Component\Yaml\Exception\ParseException``)
        - 0
        - The file is not valid YAML

The parser does not check:

*   whether a controller class exists or has the named actions,
*   whether actions are empty (``''``, ``~``, ``[]``, ``'list,'`` and
    ``['list', '']`` are passed to TYPO3, empty actions have no effect),
*   whether the actions are strings (TYPO3 converts numbers and booleans),
*   whether the actions in ``nonCacheableControllerActions`` are also
    listed in ``controllerActions``,
*   whether ``registration`` is a map rather than a list (the entries of a
    list are ignored),
*   whether a plugin name is used twice.

These errors do not stop TYPO3 from booting. They surface later in TYPO3
itself, for example when the plugin is rendered.

..  _configuration-yaml-plugins-benefits:

Benefits
========

*   Declarative configuration instead of PHP classes
*   No PHP class needed for a simple plugin
*   Configuration and registration of a plugin in one file
