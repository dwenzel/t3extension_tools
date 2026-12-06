..  _developer:

=====================
Interfaces and Traits
=====================

This document provides a comprehensive overview of all interfaces and their
corresponding trait implementations in the TYPO3 Extension Tools package.
The links point to the source files on GitHub.

..  _developer-overview:

Overview
========

The extension follows a strict **Interface-Trait Pattern** where each major
feature provides both an interface contract and a reusable trait
implementation. This design allows for:

*   **Flexible Integration**: Use interfaces for strict contracts, traits for
    quick implementation
*   **Modular Architecture**: Components can be used independently or combined
*   **Type Safety**: Strong typing through interface contracts
*   **Code Reusability**: Traits provide common implementations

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
        - Example

    *   - `ArgumentAwareInterface`_
        - `ArgumentAwareTrait`_
        - Commands that accept arguments
        - `ExampleCommand`_ (deprecated, see
          :ref:`upgrade-7-1-example-command`)

    *   - `OptionAwareInterface`_
        - `OptionAwareTrait`_
        - Commands that accept options
        - `ExampleCommand`_ (deprecated, see
          :ref:`upgrade-7-1-example-command`)

    *   - `StatusAwareInterface`_
        - \-
        - Commands with status reporting
        - `Status`_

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
        - `ExampleOption`_, `ConnectionOption`_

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
        - Used By

    *   - `ConfigureTrait`_
        - Command configuration helpers
        - `ExampleCommand`_ (deprecated, see
          :ref:`upgrade-7-1-example-command`)

    *   - `ExecuteSqlTrait`_
        - Executes an SQL file through Doctrine DBAL
        - `ExampleCommand`_ (deprecated, see
          :ref:`upgrade-7-1-example-command`)

    *   - `InitializeTrait`_
        - Command initialization
        - Various commands

    *   - `InputPropertiesTrait`_
        - Input property management
        - Command classes

Upgrade Wizards
---------------

Namespace: ``DWenzel\T3extensionTools\Traits\Upgrade\``

..  list-table::
    :header-rows: 1

    *   - Trait
        - Purpose
        - Interface Pattern

    *   - `DatabaseConnectionAwareTrait`_
        - Database connection management
        - Migration tasks

    *   - `DescriptionTrait`_
        - Wizard descriptions
        - Upgrade wizards

    *   - `MarkingDoneTrait`_
        - Task completion tracking
        - Update processes

    *   - `PrerequisitesTrait`_
        - Prerequisites checking
        - Upgrade wizards

    *   - `TitleTrait`_
        - Wizard titles
        - Upgrade wizards

    *   - `UpgradeWizardTrait`_
        - Complete wizard implementation
        - Upgrade wizards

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
        - Plugin processing logic
        - Service classes

..  _developer-usage-examples:

Usage Examples
==============

Basic Plugin Configuration
--------------------------

..  code-block:: php

    <?php

    namespace MyVendor\MyExtension\Configuration;

    use DWenzel\T3extensionTools\Configuration\PluginConfigurationInterface;
    use DWenzel\T3extensionTools\Configuration\PluginConfigurationTrait;
    use MyVendor\MyExtension\Controller\MyController;
    use TYPO3\CMS\Extbase\Utility\ExtensionUtility;

    class MyPluginConfiguration implements PluginConfigurationInterface
    {
        use PluginConfigurationTrait;

        // The trait reads these properties, all of them must be set
        protected string $extensionName = 'MyExtension';
        protected string $pluginName = 'MyPlugin';
        protected string $pluginType = ExtensionUtility::PLUGIN_TYPE_CONTENT_ELEMENT;
        protected array $controllerActions = [
            MyController::class => 'list,show,detail',
        ];
        protected array $nonCacheableControllerActions = [];
    }

..  code-block:: yaml
    :caption: EXT:my_extension/Configuration/Services.yaml

    services:
      MyVendor\MyExtension\Configuration\MyPluginConfiguration:
        tags:
          - name: 't3extensionTools.pluginConfiguration'

See :ref:`Class-Based Plugin Configuration <configuration-php-plugins>` for
plugins that are also registered in the backend.

Console Command with Arguments and Options
------------------------------------------

The command does not configure its arguments and options itself.
`ConfigureTrait`_ implements ``configure()``: it sets description and help
from the constants ``MESSAGE_DESCRIPTION_COMMAND`` and
``MESSAGE_HELP_COMMAND`` and adds the arguments from ``getArguments()``
(`ArgumentAwareInterface`_) and the options from ``getOptions()``
(`OptionAwareInterface`_). `ArgumentAwareTrait`_ and `OptionAwareTrait`_
return the static properties ``$argumentsToConfigure`` and
``$optionsToConfigure``. Each entry is the name of a class implementing
`InputArgumentInterface`_ or `InputOptionInterface`_.

..  code-block:: php

    <?php

    namespace MyVendor\MyExtension\Command;

    use DWenzel\T3extensionTools\Command\ArgumentAwareInterface;
    use DWenzel\T3extensionTools\Command\OptionAwareInterface;
    use DWenzel\T3extensionTools\Traits\Command\ArgumentAwareTrait;
    use DWenzel\T3extensionTools\Traits\Command\ConfigureTrait;
    use DWenzel\T3extensionTools\Traits\Command\OptionAwareTrait;
    use MyVendor\MyExtension\Command\Argument\NameArgument;
    use MyVendor\MyExtension\Command\Option\GreetingOption;
    use Symfony\Component\Console\Command\Command;
    use Symfony\Component\Console\Input\InputInterface;
    use Symfony\Component\Console\Output\OutputInterface;

    class MyCommand extends Command implements ArgumentAwareInterface, OptionAwareInterface
    {
        use ArgumentAwareTrait;
        use ConfigureTrait;
        use OptionAwareTrait;

        public const MESSAGE_DESCRIPTION_COMMAND = 'Greets someone';
        public const MESSAGE_HELP_COMMAND = 'Prints a greeting for the given name';

        protected static array $argumentsToConfigure = [
            NameArgument::class,
        ];

        protected static array $optionsToConfigure = [
            GreetingOption::class,
        ];

        protected function execute(InputInterface $input, OutputInterface $output): int
        {
            $output->writeln(
                $input->getOption(GreetingOption::NAME) . ' ' . $input->getArgument(NameArgument::NAME)
            );
            return Command::SUCCESS;
        }
    }

Arguments and options are classes with constants, the traits
`InputArgumentTrait`_ and `InputOptionTrait`_ provide the static methods of
the interfaces:

..  code-block:: php

    <?php

    namespace MyVendor\MyExtension\Command\Argument;

    use DWenzel\T3extensionTools\Command\Argument\InputArgumentInterface;
    use DWenzel\T3extensionTools\Traits\Command\Argument\InputArgumentTrait;
    use Symfony\Component\Console\Input\InputArgument;

    class NameArgument implements InputArgumentInterface
    {
        use InputArgumentTrait;

        public const NAME = 'name';
        public const DESCRIPTION = 'Name to greet';
        public const MODE = InputArgument::REQUIRED;
        public const DEFAULT = null;
    }

..  code-block:: php

    <?php

    namespace MyVendor\MyExtension\Command\Option;

    use DWenzel\T3extensionTools\Command\Option\InputOptionInterface;
    use DWenzel\T3extensionTools\Traits\Command\Option\InputOptionTrait;
    use Symfony\Component\Console\Input\InputOption;

    class GreetingOption implements InputOptionInterface
    {
        use InputOptionTrait;

        public const NAME = 'greeting';
        public const SHORTCUT = 'g';
        public const DESCRIPTION = 'Greeting to use';
        public const MODE = InputOption::VALUE_REQUIRED;
        public const DEFAULT = 'Hello';
    }

The command is registered with the ``console.command`` tag:

..  code-block:: yaml
    :caption: EXT:my_extension/Configuration/Services.yaml

    services:
      MyVendor\MyExtension\Command\MyCommand:
        tags:
          - name: 'console.command'
            command: 'my-extension:greet'

Upgrade Wizard
--------------

..  code-block:: php

    <?php
    use DWenzel\T3extensionTools\Traits\Upgrade\UpgradeWizardTrait;
    use TYPO3\CMS\Install\Attribute\UpgradeWizard;
    use TYPO3\CMS\Install\Updates\DatabaseUpdatedPrerequisite;
    use TYPO3\CMS\Install\Updates\UpgradeWizardInterface;

    #[UpgradeWizard('myExtension_myUpgradeWizard')]
    class MyUpgradeWizard implements UpgradeWizardInterface
    {
        use UpgradeWizardTrait;

        public const TITLE = 'My Extension Upgrade';
        public const DESCRIPTION = 'Upgrades my extension data to the latest format';
        public const PRE_REQUISITES = [DatabaseUpdatedPrerequisite::class];

        public function executeUpdate(): bool
        {
            // Perform upgrade logic here
            return true;
        }

        public function updateNecessary(): bool
        {
            // Check if upgrade is needed
            return false;
        }
    }

The ``#[UpgradeWizard]`` attribute registers the wizard if the class is
autoconfigured in :file:`Configuration/Services.yaml`.

..  _developer-guidelines:

Development Guidelines
======================

#.  **Always implement interfaces** when using the provided traits
#.  **Use type declarations** for all methods and properties
#.  **Follow PSR-4 namespacing** for custom implementations
#.  **Document public methods** with PHPDoc blocks
#.  **Test interface contracts** in your unit tests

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

..  Example classes. ExampleCommand is deprecated since 7.1 and will be
..  removed in 8.0, see upgrade-7-1-example-command.
..  _ExampleCommand: https://github.com/dwenzel/t3extension_tools/blob/main/Classes/Command/ExampleCommand.php
..  _ExampleOption: https://github.com/dwenzel/t3extension_tools/blob/main/Classes/Command/Option/ExampleOption.php
..  _ConnectionOption: https://github.com/dwenzel/t3extension_tools/blob/main/Classes/Command/Option/ConnectionOption.php
..  _AgeArgument: https://github.com/dwenzel/t3extension_tools/blob/main/Classes/Command/Argument/AgeArgument.php
..  _DirectoryArgument: https://github.com/dwenzel/t3extension_tools/blob/main/Classes/Command/Argument/DirectoryArgument.php
..  _Status: https://github.com/dwenzel/t3extension_tools/blob/main/Classes/Command/Status.php
