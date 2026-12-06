..  _developer-commands:

================
Console Commands
================

A command of your extension can define its arguments and options as classes
and let ``ConfigureTrait`` add them. The command itself is a Symfony command
as usual.

..  contents:: Table of Contents
    :local:
    :depth: 1

..  _developer-commands-arguments-options:

Argument and option classes
===========================

An argument class implements ``InputArgumentInterface`` and uses
``InputArgumentTrait``. The trait implements the static methods of the
interface and returns the constants of the class:

..  list-table::
    :header-rows: 1

    *   - Constant
        - Method
        - Passed to

    *   - ``NAME``
        - ``name()``
        - Name of the argument
    *   - ``DESCRIPTION``
        - ``description()``
        - Description in the help of the command
    *   - ``MODE``
        - ``mode()``
        - ``InputArgument::REQUIRED``, ``OPTIONAL`` or ``IS_ARRAY``
    *   - ``DEFAULT``
        - ``defaultValue()``
        - Default value, ``null`` for none

An option class implements ``InputOptionInterface`` and uses
``InputOptionTrait``. It has the same constants, ``MODE`` takes the
``InputOption::VALUE_*`` constants, and in addition ``SHORTCUT``
(``shortCut()``). Use an empty string for an option without shortcut.

All constants must be defined, the traits read them without a check.
Scalar values of ``NAME``, ``DESCRIPTION``, ``DEFAULT`` and ``SHORTCUT`` are
converted to string (e.g. ``90`` to ``'90'``), numeric values of ``MODE`` to
``int``. ``defaultValue()`` returns a string or ``null``: for an array
default, e.g. of an ``IS_ARRAY`` argument, override ``defaultValue()``.

..  example-source: Tests/Functional/Fixtures/Extensions/test_examples/Classes/Command/Argument/NameArgument.php

..  code-block:: php
    :caption: Argument class

    namespace DWenzel\T3extensionTools\TestExamples\Command\Argument;

    use DWenzel\T3extensionTools\Command\Argument\InputArgumentInterface;
    use DWenzel\T3extensionTools\Traits\Command\Argument\InputArgumentTrait;
    use Symfony\Component\Console\Input\InputArgument;

    /**
     * Argument of GreetCommand.
     */
    class NameArgument implements InputArgumentInterface
    {
        use InputArgumentTrait;

        public const NAME = 'name';
        public const DESCRIPTION = 'Name to greet';
        public const MODE = InputArgument::REQUIRED;
        public const DEFAULT = null;
    }

..  example-source: Tests/Functional/Fixtures/Extensions/test_examples/Classes/Command/Option/GreetingOption.php

..  code-block:: php
    :caption: Option class

    namespace DWenzel\T3extensionTools\TestExamples\Command\Option;

    use DWenzel\T3extensionTools\Command\Option\InputOptionInterface;
    use DWenzel\T3extensionTools\Traits\Command\Option\InputOptionTrait;
    use Symfony\Component\Console\Input\InputOption;

    /**
     * Option of GreetCommand.
     */
    class GreetingOption implements InputOptionInterface
    {
        use InputOptionTrait;

        public const NAME = 'greeting';
        public const SHORTCUT = 'g';
        public const DESCRIPTION = 'Greeting to use';
        public const MODE = InputOption::VALUE_REQUIRED;
        public const DEFAULT = 'Hello';
    }

The class ``ConnectionOption`` of this extension is an option class as well:
the option ``--connection`` (``-c``) with the default connection name
``Default``. :ref:`ExecuteSqlTrait <developer-execute-sql>` reads it.

..  _developer-commands-configure-trait:

``ConfigureTrait``
==================

``ConfigureTrait`` implements ``configure()`` of the command:

#.  It sets the description to the constant ``MESSAGE_DESCRIPTION_COMMAND``
    and the help to the constant ``MESSAGE_HELP_COMMAND``. Both constants
    must be defined in the command class.
#.  If the command implements ``ArgumentAwareInterface``, it adds an argument
    for each class returned by ``getArguments()``.
#.  If the command implements ``OptionAwareInterface``, it adds an option for
    each class returned by ``getOptions()``.

Classes that do not implement ``InputArgumentInterface`` or
``InputOptionInterface`` are skipped without notice. The arguments are added
in the order of the list.

``ArgumentAwareTrait`` and ``OptionAwareTrait`` implement ``getArguments()``
and ``getOptions()``. They return the static properties
``$argumentsToConfigure`` and ``$optionsToConfigure``, lists of class names.
If your command overrides ``configure()``, call the method of the trait,
e.g. by importing it under another name
(``use ConfigureTrait { configure as configureFromConstants; }``).

..  example-source: Tests/Functional/Fixtures/Extensions/test_examples/Classes/Command/GreetCommand.php

..  code-block:: php
    :caption: Command class

    namespace DWenzel\T3extensionTools\TestExamples\Command;

    use DWenzel\T3extensionTools\Command\ArgumentAwareInterface;
    use DWenzel\T3extensionTools\Command\OptionAwareInterface;
    use DWenzel\T3extensionTools\TestExamples\Command\Argument\NameArgument;
    use DWenzel\T3extensionTools\TestExamples\Command\Option\GreetingOption;
    use DWenzel\T3extensionTools\Traits\Command\ArgumentAwareTrait;
    use DWenzel\T3extensionTools\Traits\Command\ConfigureTrait;
    use DWenzel\T3extensionTools\Traits\Command\OptionAwareTrait;
    use Symfony\Component\Console\Command\Command;
    use Symfony\Component\Console\Input\InputInterface;
    use Symfony\Component\Console\Output\OutputInterface;

    /**
     * Command with an argument and an option, configured by ConfigureTrait.
     */
    class GreetCommand extends Command implements ArgumentAwareInterface, OptionAwareInterface
    {
        use ArgumentAwareTrait;
        use ConfigureTrait;
        use OptionAwareTrait;

        public const string MESSAGE_DESCRIPTION_COMMAND = 'Greets someone';
        public const string MESSAGE_HELP_COMMAND = 'Prints a greeting for the given name';

        /**
         * @var string[]
         */
        protected static array $argumentsToConfigure = [
            NameArgument::class,
        ];

        /**
         * @var string[]
         */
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

..  _developer-commands-registration:

Registration
============

Register the command with the tag ``console.command`` in the
:file:`Configuration/Services.yaml` of your extension. The attribute
``command`` is the name of the command. ``schedulable: false`` hides it from
the TYPO3 scheduler.

..  example-source: Tests/Functional/Fixtures/Extensions/test_examples/Configuration/Services.yaml

..  code-block:: yaml
    :caption: Configuration/Services.yaml

    DWenzel\T3extensionTools\TestExamples\Command\GreetCommand:
      tags:
        - name: 'console.command'
          command: 'test-examples:greet'
          schedulable: false

The command then runs with ``vendor/bin/typo3 test-examples:greet World``
and prints ``Hello World``; with ``-g Hi`` it prints ``Hi World``.

The functional test ``Tests/Functional/Command/GreetCommandTest.php`` covers
the registration, the definition of the argument and the option, and the
output.
