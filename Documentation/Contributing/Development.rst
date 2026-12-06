..  _development:

=================
Development Guide
=================

This guide provides comprehensive information for developers working with or
extending the TYPO3 Extension Tools package.

..  contents:: Table of Contents
    :local:
    :depth: 1

..  _development-setup:

Development Setup
=================

Prerequisites
-------------

*   **PHP**: 8.3 - 8.4
*   **TYPO3**: 13.4.0 - 14.3.99
*   **Composer**: 2.0+
*   **Git**: Latest stable version

Initial Setup
-------------

#.  **Clone and Install Dependencies**

    ..  code-block:: bash

        git clone <repository-url>
        cd t3extension-tools
        composer install

#.  **Verify Installation**

    ..  code-block:: bash

        composer test
        composer lint

#.  **IDE Configuration**

    *   Import :file:`.editorconfig` settings
    *   Configure PHPStan for real-time analysis
    *   Set up PHP-CS-Fixer integration

..  _development-code-quality-workflow:

Code Quality Workflow
=====================

Daily Development Cycle
-----------------------

..  code-block:: bash

    # 1. Before starting work
    composer lint

    # 2. During development (fix issues as you go)
    composer fix:php
    composer sca:php

    # 3. Before committing
    composer lint && composer test

Comprehensive Quality Check
---------------------------

..  code-block:: bash

    # Full quality assurance pipeline
    composer fix              # Fix all auto-fixable issues
    composer lint             # Check for remaining issues
    composer test             # Run test suite
    composer sca:php          # Static analysis

Tool-Specific Usage
-------------------

PHP-CS-Fixer
~~~~~~~~~~~~

..  code-block:: bash

    # Check specific files
    .Build/bin/php-cs-fixer fix Classes/MyClass.php --dry-run

    # Fix with custom rules
    .Build/bin/php-cs-fixer fix --config=.php-cs-fixer.custom.php

PHPStan
~~~~~~~

..  code-block:: bash

    # Analyze specific directory
    .Build/bin/phpstan analyse Classes/Command --level 8

    # Generate baseline for existing issues
    .Build/bin/phpstan analyse --generate-baseline

Rector
~~~~~~

..  code-block:: bash

    # Preview changes
    .Build/bin/rector process --dry-run

    # Apply specific rule set
    .Build/bin/rector process --config=rector-custom.php

..  _development-testing-strategy:

Testing Strategy
================

Unit Tests
----------

Test Structure
~~~~~~~~~~~~~~

..  code-block:: text

    Tests/
    ├── Unit/
    │   ├── Command/
    │   ├── Configuration/
    │   ├── Service/
    │   └── Traits/
    └── Build/
        └── UnitTests.xml

Writing Tests
~~~~~~~~~~~~~

..  code-block:: php

    <?php
    declare(strict_types=1);

    namespace DWenzel\T3extensionTools\Tests\Unit\Command;

    use DWenzel\T3extensionTools\Command\ExampleCommand;
    use PHPUnit\Framework\TestCase;

    class ExampleCommandTest extends TestCase
    {
        protected ExampleCommand $subject;

        protected function setUp(): void
        {
            $this->subject = new ExampleCommand();
        }

        public function testCommandCreation(): void
        {
            self::assertInstanceOf(ExampleCommand::class, $this->subject);
        }
    }

Test Execution
~~~~~~~~~~~~~~

..  code-block:: bash

    # Run all tests
    composer test

    # Run specific test class
    .Build/bin/phpunit -c Tests/Build/UnitTests.xml --filter DeleteLogsTest

    # Run with coverage
    XDEBUG_MODE=coverage .Build/bin/phpunit -c Tests/Build/UnitTests.xml --coverage-html coverage/

Test Coverage Goals
-------------------

*   **Minimum Coverage**: 80%
*   **Critical Components**: 95%
*   **Interfaces**: 100% (through implementation tests)

..  _development-running-the-tests:

Running the Tests
=================

Unit and functional tests run with a local PHP, DDEV is not needed. The
functional tests use SQLite (``pdo_sqlite``, set as default in
:file:`Tests/Build/FunctionalTests.xml`), as in the ``Tests`` workflow. The
test scripts target the TYPO3 version installed by Composer (TYPO3 14.3:
``composer update -W --with typo3/cms-core:^14.3``).

Optionally the tests run in the `DDEV <https://ddev.readthedocs.io/>`__
environment of the repository (PHP 8.4). There the functional tests use the
MariaDB service ``db`` instead of SQLite: they create and drop their own
databases, so no manual database setup is needed.

Prerequisites
-------------

*   PHP 8.3 or 8.4 with the extension ``pdo_sqlite``, and Composer
*   or DDEV and Docker (PHP and Composer run inside the container)

Setup
-----

..  code-block:: bash

    composer install

    # or with DDEV
    ddev start
    ddev composer install

Run the tests
-------------

..  code-block:: bash

    # Unit tests
    composer test:unit

    # Functional tests
    composer test:functional

    # Both suites
    composer test

Run a single test class or method with the matching PHPUnit configuration:

..  code-block:: bash

    .Build/bin/phpunit -c Tests/Build/UnitTests.xml --filter DeleteLogsTest
    .Build/bin/phpunit -c Tests/Build/FunctionalTests.xml --filter ExtensionLoadedTest

With DDEV prefix the commands with ``ddev`` (``ddev composer test``,
``ddev exec .Build/bin/phpunit ...``).

``composer test:phpstan`` is an alias of ``composer sca:php``.

Coverage
--------

Coverage needs PCOV or Xdebug. PCOV is installed in the DDEV web container.
Each command prints a text summary and writes an HTML report to
:file:`.Build/log/coverage/html/`:

..  code-block:: bash

    ddev composer test:coverage:unit
    ddev composer test:coverage:functional

Cleanup
-------

The testing framework does not remove the instance folders it creates, nor
the databases it creates in DDEV. Remove them when they pile up:

..  code-block:: bash

    rm -rf .Build/Web/typo3temp/var/tests

    # DDEV only
    ddev mysql -uroot -proot -N -e "SHOW DATABASES LIKE 'func\_test\_ft%';" \
      | xargs -I{} ddev mysql -uroot -proot -e "DROP DATABASE \`{}\`;"

Troubleshooting
---------------

*   **could not find driver**: the PHP extension ``pdo_sqlite`` is missing.
*   **Access denied for user 'db'@'%'** (DDEV): the functional tests must
    connect as ``root``. The credentials come from ``web_environment`` in
    :file:`.ddev/config.yaml`; do not override them with the default ``db``
    user.
*   **No code coverage driver available**: run the coverage through the
    ``test:coverage:*`` scripts inside DDEV, where PCOV is available. Outside
    DDEV install PCOV or Xdebug and set ``XDEBUG_MODE=coverage``.
*   **No tests executed**: the test scripts fail on an empty suite. Check the
    ``<directory>`` paths in :file:`Tests/Build/UnitTests.xml` and
    :file:`Tests/Build/FunctionalTests.xml`.
*   **Unable to determine path to entry script**: the web root
    :file:`.Build/Web` is missing or empty. Run ``composer install`` to
    recreate it, then run the tests again. DDEV creates an empty
    :file:`.Build/Web` itself, so ``ddev start`` works before the first
    install.

..  _development-rendering-the-documentation:

Rendering the Documentation
===========================

The documentation in :file:`Documentation/` is written in reStructuredText and
rendered with the TYPO3 render-guides, as on docs.typo3.org. To render it
locally into :file:`Documentation-GENERATED-temp/`:

..  code-block:: bash

    docker run --rm --pull always --user "$(id -u):$(id -g)" \
        -v "$(pwd)":/project \
        ghcr.io/typo3-documentation/render-guides:latest --config=Documentation

The workflow ``documentation.yml`` renders with ``--minimal-test``, which fails
on warnings such as unresolved references. It runs on changes in
:file:`Documentation/`, of :file:`composer.json` and of the workflow itself.

The workflow uses a fixed version of the image (``render-guides:0.47.5``), so
that a new release does not break the check unnoticed; docs.typo3.org renders
with the current release. To update it, look up the newest tag in the
`releases of render-guides <https://github.com/TYPO3-Documentation/render-guides/releases>`__,
render locally with that tag and ``--minimal-test``, fix any new warnings and
change the tag in :file:`.github/workflows/documentation.yml`.

..  _development-architecture-patterns:

Architecture Patterns
=====================

Interface-Trait Pattern
-----------------------

**Purpose**: Provide flexible, reusable components with strong typing.

**Implementation**:

..  code-block:: php

    // 1. Define interface contract
    interface MyFeatureInterface
    {
        public function doSomething(): string;
    }

    // 2. Implement trait with logic
    trait MyFeatureTrait
    {
        public function doSomething(): string
        {
            return 'implemented';
        }
    }

    // 3. Use in consuming class
    class MyClass implements MyFeatureInterface
    {
        use MyFeatureTrait;
    }

Service Layer Pattern
---------------------

**Purpose**: Centralize business logic and provide dependency injection.

**Implementation**:

..  code-block:: php

    // 1. Define service interface
    interface MyServiceInterface
    {
        public function process(): void;
    }

    // 2. Implement service
    class MyService implements MyServiceInterface
    {
        public function process(): void
        {
            // Business logic here
        }
    }

    // 3. Register in Services.yaml
    services:
      DWenzel\T3extensionTools\Service\MyService:
        public: true

Command Pattern
---------------

**Purpose**: Encapsulate console commands with modular configuration.

**Implementation**:

..  code-block:: php

    class MyCommand extends Command implements ArgumentAwareInterface, OptionAwareInterface
    {
        use ArgumentAwareTrait;
        use ConfigureTrait;
        use OptionAwareTrait;

        // ConfigureTrait::configure() reads these constants ...
        public const MESSAGE_DESCRIPTION_COMMAND = 'My command description';
        public const MESSAGE_HELP_COMMAND = 'My command help';

        // ... and adds the arguments and options returned by
        // getArguments() and getOptions()
        protected static array $argumentsToConfigure = [MyArgument::class];
        protected static array $optionsToConfigure = [MyOption::class];

        protected function execute(InputInterface $input, OutputInterface $output): int
        {
            // Command logic here
            return Command::SUCCESS;
        }
    }

..  _development-extension-integration:

Extension Integration
=====================

Using as Dependency
-------------------

#.  **Install Package**

    ..  code-block:: bash

        composer require dwenzel/t3extension-tools

#.  **Implement Interfaces**

    ..  code-block:: php

        use DWenzel\T3extensionTools\Configuration\PluginConfigurationInterface;
        use DWenzel\T3extensionTools\Configuration\PluginConfigurationTrait;

        class MyExtensionPluginConfig implements PluginConfigurationInterface
        {
            use PluginConfigurationTrait;
            // Implementation here
        }

#.  **Register Services**

    ..  code-block:: yaml

        # Configuration/Services.yaml
        services:
          MyVendor\MyExtension\Configuration\MyExtensionPluginConfig:
            tags:
              - name: 't3extensionTools.pluginConfiguration'

Extending Functionality
-----------------------

Custom Command Arguments
~~~~~~~~~~~~~~~~~~~~~~~~

..  code-block:: php

    use DWenzel\T3extensionTools\Command\Argument\InputArgumentInterface;
    use DWenzel\T3extensionTools\Traits\Command\Argument\InputArgumentTrait;
    use Symfony\Component\Console\Input\InputArgument;

    class CustomArgument implements InputArgumentInterface
    {
        // name(), description(), mode() and defaultValue() return the constants
        use InputArgumentTrait;

        public const NAME = 'custom-arg';
        public const DESCRIPTION = 'Custom argument description';
        public const MODE = InputArgument::OPTIONAL;
        public const DEFAULT = null;
    }

Extension Constants
~~~~~~~~~~~~~~~~~~~

Despite its name, ``SettingsInterface`` is a class with constants (the
extension key and common array keys), not an interface. It cannot be
implemented. Reference its constants or extend the class:

..  code-block:: php

    use DWenzel\T3extensionTools\Configuration\SettingsInterface;

    $settings = $configuration[SettingsInterface::SETTINGS] ?? [];

    class MySettings extends SettingsInterface
    {
        public const EXTENSION_KEY = 'my_extension';
    }

..  _development-contributing-guidelines:

Contributing Guidelines
=======================

The branching model, the workflow for changes, commit tags and the release
steps are described in
`CONTRIBUTING.md <https://github.com/dwenzel/t3extension_tools/blob/main/CONTRIBUTING.md>`__
and summarised in the :ref:`Contributing <contributing>` chapter.

Code Standards
--------------

PHP Standards
~~~~~~~~~~~~~

*   **PSR-12**: Coding style standard
*   **PSR-4**: Autoloading standard
*   **Strict Types**: Always declare ``declare(strict_types=1);``
*   **Type Declarations**: Use for all parameters and return values
*   **Documentation**: PHPDoc for public methods

Testing Requirements
--------------------

*   **Unit Tests**: Required for all new features
*   **Interface Tests**: Test interface contracts
*   **Coverage**: Minimum 80% for new code
*   **Integration**: Test with TYPO3 framework

Documentation Requirements
--------------------------

*   **README**: Update for new features
*   **Interface Docs**: Document new interfaces/traits
*   **Code Examples**: Provide usage examples
*   **CLAUDE.md**: Update AI assistant guidance

..  _development-performance:

Performance Considerations
==========================

Optimization Guidelines
-----------------------

#.  **Lazy Loading**: Use dependency injection for heavy services
#.  **Caching**: Implement where appropriate
#.  **Memory Usage**: Monitor in long-running commands
#.  **Database Queries**: Optimize for large datasets

Profiling Tools
---------------

..  code-block:: bash

    # Memory usage analysis
    php -d memory_limit=128M .Build/bin/phpunit --coverage-text

    # Performance profiling with Xdebug
    XDEBUG_MODE=profile php script.php

..  _development-debugging:

Debugging
=========

Common Debug Techniques
-----------------------

..  code-block:: php

    // 1. Debug output in commands
    $output->writeln('Debug: ' . var_export($variable, true));

    // 2. TYPO3 logging
    use TYPO3\CMS\Core\Log\LogManager;
    $logger = GeneralUtility::makeInstance(LogManager::class)->getLogger(__CLASS__);
    $logger->debug('Debug message', ['context' => $data]);

    // 3. Exception handling
    try {
        // risky code
    } catch (\Exception $e) {
        $output->writeln('<error>' . $e->getMessage() . '</error>');
    }

IDE Configuration
-----------------

PhpStorm Settings
~~~~~~~~~~~~~~~~~

*   Import :file:`.editorconfig`
*   Configure PHP interpreter (8.3+)
*   Set up PHPUnit test runner
*   Configure PHP-CS-Fixer integration

VS Code Extensions
~~~~~~~~~~~~~~~~~~

*   PHP Intelephense
*   PHP CS Fixer
*   EditorConfig for VS Code
*   GitLens

..  _development-resources:

Resources
=========

*   `TYPO3 Documentation <https://docs.typo3.org/>`__
*   `PSR Standards <https://www.php-fig.org/psr/>`__
*   `PHPUnit Documentation <https://phpunit.de/documentation.html>`__
*   `Symfony Console Component <https://symfony.com/doc/current/components/console.html>`__
