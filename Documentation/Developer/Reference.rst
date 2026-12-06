..  _developer-reference:

=====================
Interfaces and Traits
=====================

Overview of the interfaces and their trait implementations. The links point
to the source files on GitHub.

..  _developer-command-system:

Command System
==============

Core Command Interfaces
-----------------------

Namespace: ``DWenzel\T3extensionTools\Command\``

..  list-table::
    :header-rows: 1

    *   - Interface
        - Implementation
        - Purpose
        - Guide

    *   - `ArgumentAwareInterface`_
        - `ArgumentAwareTrait`_
        - Commands that accept arguments
        - :ref:`developer-commands`

    *   - `OptionAwareInterface`_
        - `OptionAwareTrait`_
        - Commands that accept options
        - :ref:`developer-commands`

    *   - `StatusAwareInterface`_
        - `Status`_
        - Status codes (deprecated since 7.0, use the constants of
          Symfony's ``Command``)
        - :ref:`upgrade-7-deprecations`

Command Arguments
-----------------

Namespace: ``DWenzel\T3extensionTools\Command\Argument\``

..  list-table::
    :header-rows: 1

    *   - Interface
        - Implementation
        - Purpose
        - Examples

    *   - `InputArgumentInterface`_
        - `InputArgumentTrait`_
        - Command argument definitions
        - `AgeArgument`_, `DirectoryArgument`_

Command Options
---------------

Namespace: ``DWenzel\T3extensionTools\Command\Option\``

..  list-table::
    :header-rows: 1

    *   - Interface
        - Implementation
        - Purpose
        - Examples

    *   - `InputOptionInterface`_
        - `InputOptionTrait`_
        - Command option definitions
        - `ConnectionOption`_

..  _developer-configuration-system:

Configuration System
====================

Plugin Management
-----------------

Namespace: ``DWenzel\T3extensionTools\Configuration\``

..  list-table::
    :header-rows: 1

    *   - Interface
        - Implementation
        - Purpose
        - Service

    *   - `PluginConfigurationInterface`_
        - `PluginConfigurationTrait`_
        - Plugin configuration contracts
        - `PluginConfigurationService`_

    *   - `PluginRegistrationInterface`_
        - `PluginRegistrationTrait`_
        - Plugin registration logic
        - `PluginRegistrationService`_

    *   - `SettingsInterface`_
        - \-
        - Constants: extension key and common array keys. A class, not an
          interface: reference the constants or extend it.
        - \-

See :ref:`developer-plugin-classes` and :ref:`configuration-php-plugins`.

..  _developer-utility-traits:

Utility Traits
==============

Command Utilities
-----------------

Namespace: ``DWenzel\T3extensionTools\Traits\Command\``

..  list-table::
    :header-rows: 1

    *   - Trait
        - Purpose
        - Guide

    *   - `ConfigureTrait`_
        - Implements ``configure()``: description, help, arguments and
          options
        - :ref:`developer-commands-configure-trait`

    *   - `ExecuteSqlTrait`_
        - Executes an SQL file through Doctrine DBAL
        - :ref:`developer-execute-sql`

    *   - `InitializeTrait`_
        - Implements ``initialize()``: creates the ``SymfonyStyle`` in
          ``$io``
        - :ref:`developer-execute-sql`

    *   - `InputPropertiesTrait`_
        - Static methods of argument and option classes, reading their
          constants; used by ``InputArgumentTrait`` and ``InputOptionTrait``
        - :ref:`developer-commands-arguments-options`

Upgrade Wizards
---------------

Namespace: ``DWenzel\T3extensionTools\Traits\Upgrade\``

..  list-table::
    :header-rows: 1

    *   - Trait
        - Purpose
        - Constant of the using class

    *   - `UpgradeWizardTrait`_
        - Uses ``TitleTrait``, ``DescriptionTrait`` and
          ``PrerequisitesTrait``
        - ``TITLE``, ``DESCRIPTION``, ``PRE_REQUISITES``

    *   - `TitleTrait`_
        - ``getTitle()``
        - ``TITLE``

    *   - `DescriptionTrait`_
        - ``getDescription()``
        - ``DESCRIPTION``

    *   - `PrerequisitesTrait`_
        - ``getPrerequisites()``
        - ``PRE_REQUISITES``

    *   - `DatabaseConnectionAwareTrait`_
        - ``getDatabaseConnection()``: connection for a table
        - ``TABLE`` (default table)

    *   - `MarkingDoneTrait`_
        - ``markWizardAsDone()``: marks the wizard as done in the registry
        - \-

See :ref:`developer-upgrade-wizards`.

Update/Migration Utilities
--------------------------

Namespace: ``DWenzel\T3extensionTools\Update\``

..  list-table::
    :header-rows: 1

    *   - Trait
        - Purpose
        - Context

    *   - ``DatabaseConnectionAwareTrait``
        - Deprecated since 7.1, use `DatabaseConnectionAwareTrait`_ from
          ``Traits\Upgrade\``, see :ref:`upgrade-7-1-other-update-traits`
        - Migration tasks

    *   - `DescribableTrait`_
        - Descriptive update tasks (deprecated since 7.1, use
          `UpgradeWizardTrait`_, see :ref:`upgrade-7-1-describable-trait`)
        - Update wizards

    *   - ``MarkingDoneTrait``
        - Deprecated since 7.1, use `MarkingDoneTrait`_ from
          ``Traits\Upgrade\``, see :ref:`upgrade-7-1-other-update-traits`
        - Update processes

..  _developer-service-components:

Service Components
==================

Processing Traits
-----------------

Namespace: ``DWenzel\T3extensionTools\Service\``

..  list-table::
    :header-rows: 1

    *   - Trait
        - Purpose
        - Used By

    *   - `PluginProcessorTrait`_
        - Calls a callback for each plugin implementing an interface
        - ``PluginConfigurationService``, ``PluginRegistrationService``

..  Command interfaces
..  _ArgumentAwareInterface: https://github.com/dwenzel/t3extension_tools/blob/main/Classes/Command/ArgumentAwareInterface.php
..  _OptionAwareInterface: https://github.com/dwenzel/t3extension_tools/blob/main/Classes/Command/OptionAwareInterface.php
..  _StatusAwareInterface: https://github.com/dwenzel/t3extension_tools/blob/main/Classes/Command/StatusAwareInterface.php
..  _InputArgumentInterface: https://github.com/dwenzel/t3extension_tools/blob/main/Classes/Command/Argument/InputArgumentInterface.php
..  _InputOptionInterface: https://github.com/dwenzel/t3extension_tools/blob/main/Classes/Command/Option/InputOptionInterface.php

..  Command traits
..  _ArgumentAwareTrait: https://github.com/dwenzel/t3extension_tools/blob/main/Classes/Traits/Command/ArgumentAwareTrait.php
..  _OptionAwareTrait: https://github.com/dwenzel/t3extension_tools/blob/main/Classes/Traits/Command/OptionAwareTrait.php
..  _InputArgumentTrait: https://github.com/dwenzel/t3extension_tools/blob/main/Classes/Traits/Command/Argument/InputArgumentTrait.php
..  _InputOptionTrait: https://github.com/dwenzel/t3extension_tools/blob/main/Classes/Traits/Command/Option/InputOptionTrait.php
..  _ConfigureTrait: https://github.com/dwenzel/t3extension_tools/blob/main/Classes/Traits/Command/ConfigureTrait.php
..  _ExecuteSqlTrait: https://github.com/dwenzel/t3extension_tools/blob/main/Classes/Traits/Command/ExecuteSqlTrait.php
..  _InitializeTrait: https://github.com/dwenzel/t3extension_tools/blob/main/Classes/Traits/Command/InitializeTrait.php
..  _InputPropertiesTrait: https://github.com/dwenzel/t3extension_tools/blob/main/Classes/Traits/Command/InputPropertiesTrait.php

..  Configuration interfaces and traits
..  _PluginConfigurationInterface: https://github.com/dwenzel/t3extension_tools/blob/main/Classes/Configuration/PluginConfigurationInterface.php
..  _PluginRegistrationInterface: https://github.com/dwenzel/t3extension_tools/blob/main/Classes/Configuration/PluginRegistrationInterface.php
..  _SettingsInterface: https://github.com/dwenzel/t3extension_tools/blob/main/Classes/Configuration/SettingsInterface.php
..  _PluginConfigurationTrait: https://github.com/dwenzel/t3extension_tools/blob/main/Classes/Configuration/PluginConfigurationTrait.php
..  _PluginRegistrationTrait: https://github.com/dwenzel/t3extension_tools/blob/main/Classes/Configuration/PluginRegistrationTrait.php

..  Service classes
..  _PluginConfigurationService: https://github.com/dwenzel/t3extension_tools/blob/main/Classes/Service/PluginConfigurationService.php
..  _PluginRegistrationService: https://github.com/dwenzel/t3extension_tools/blob/main/Classes/Service/PluginRegistrationService.php
..  _PluginProcessorTrait: https://github.com/dwenzel/t3extension_tools/blob/main/Classes/Service/PluginProcessorTrait.php

..  Upgrade traits
..  _DatabaseConnectionAwareTrait: https://github.com/dwenzel/t3extension_tools/blob/main/Classes/Traits/Upgrade/DatabaseConnectionAwareTrait.php
..  _DescriptionTrait: https://github.com/dwenzel/t3extension_tools/blob/main/Classes/Traits/Upgrade/DescriptionTrait.php
..  _MarkingDoneTrait: https://github.com/dwenzel/t3extension_tools/blob/main/Classes/Traits/Upgrade/MarkingDoneTrait.php
..  _PrerequisitesTrait: https://github.com/dwenzel/t3extension_tools/blob/main/Classes/Traits/Upgrade/PrerequisitesTrait.php
..  _TitleTrait: https://github.com/dwenzel/t3extension_tools/blob/main/Classes/Traits/Upgrade/TitleTrait.php
..  _UpgradeWizardTrait: https://github.com/dwenzel/t3extension_tools/blob/main/Classes/Traits/Upgrade/UpgradeWizardTrait.php

..  Update traits
..  _DescribableTrait: https://github.com/dwenzel/t3extension_tools/blob/main/Classes/Update/DescribableTrait.php

..  Classes of this extension used as examples
..  _ConnectionOption: https://github.com/dwenzel/t3extension_tools/blob/main/Classes/Command/Option/ConnectionOption.php
..  _AgeArgument: https://github.com/dwenzel/t3extension_tools/blob/main/Classes/Command/Argument/AgeArgument.php
..  _DirectoryArgument: https://github.com/dwenzel/t3extension_tools/blob/main/Classes/Command/Argument/DirectoryArgument.php
..  _Status: https://github.com/dwenzel/t3extension_tools/blob/main/Classes/Command/Status.php
