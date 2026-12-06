# TYPO3 Extension Tools

A comprehensive toolkit for TYPO3 CMS extension development, providing reusable components, interfaces, and development tools to streamline extension creation and maintenance.

## Installation

```bash
composer require dwenzel/t3extension-tools
```

**Note**: This extension is primarily distributed via Composer. TYPO3 Extension Repository updates are sporadic - always use the latest Composer version.

## Features

### Core Components
* **Plugin Registration**: Automated plugin configuration and registration services
* **Console Commands**: Extensible command framework with modular argument/option handling
* **Configuration Management**: Interfaces and services for extension configuration
* **Upgrade Wizards**: Traits for TYPO3 version migration support
* **Icon Registration**: Utilities for bitmap and SVG icon registration (deprecated since 6.2, use `Configuration/Icons.php`)

### Development Tools
* **Code Quality**: Comprehensive linting and formatting tools (PHP-CS-Fixer, PHPStan, Rector)
* **Testing**: PHPUnit integration with TYPO3 Testing Framework
* **Documentation**: Automated code analysis and interface documentation
* **Standards Compliance**: TYPO3 coding standards enforcement

## Quick Start

### 1. Development Commands

```bash
# Install dependencies
composer install

# Run all quality checks
composer lint

# Fix all code quality issues
composer fix

# Run tests
composer test

# Static code analysis
composer sca:php
```

### 2. Plugin Configuration Example

```php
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
        MyController::class => 'list,show',
    ];
    protected array $nonCacheableControllerActions = [];
}
```

Tag the class in `Configuration/Services.yaml` of your extension, so that the
`PluginConfigurationService` finds it:

```yaml
services:
  MyVendor\MyExtension\Configuration\MyPluginConfiguration:
    tags:
      - name: 't3extensionTools.pluginConfiguration'
```

A class that also registers the plugin in the backend implements
`PluginRegistrationInterface` and gets both tags
(`t3extensionTools.pluginConfiguration` and `t3extensionTools.pluginRegistration`),
see [Class-Based Plugin Configuration](Documentation/Configuration/PhpPlugins.rst).

### 3. Console Command Example

`ConfigureTrait::configure()` sets description and help from the constants
`MESSAGE_DESCRIPTION_COMMAND` and `MESSAGE_HELP_COMMAND` and adds the arguments
returned by `getArguments()` (and the options returned by `getOptions()` for an
`OptionAwareInterface`). `ArgumentAwareTrait::getArguments()` returns the
static property `$argumentsToConfigure`.

```php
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
```

```php
<?php

namespace MyVendor\MyExtension\Command;

use DWenzel\T3extensionTools\Command\ArgumentAwareInterface;
use DWenzel\T3extensionTools\Traits\Command\ArgumentAwareTrait;
use DWenzel\T3extensionTools\Traits\Command\ConfigureTrait;
use MyVendor\MyExtension\Command\Argument\NameArgument;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

class MyCommand extends Command implements ArgumentAwareInterface
{
    use ArgumentAwareTrait;
    use ConfigureTrait;

    public const MESSAGE_DESCRIPTION_COMMAND = 'Greets someone';
    public const MESSAGE_HELP_COMMAND = 'Prints a greeting for the given name';

    protected static array $argumentsToConfigure = [
        NameArgument::class,
    ];

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $output->writeln('Hello ' . $input->getArgument(NameArgument::NAME));
        return Command::SUCCESS;
    }
}
```

```yaml
# Configuration/Services.yaml
services:
  MyVendor\MyExtension\Command\MyCommand:
    tags:
      - name: 'console.command'
        command: 'my-extension:greet'
```

## Architecture

### Interface-Trait Pattern
Each major feature provides both an interface and a corresponding trait implementation, allowing for flexible integration while maintaining strict contracts.

### Service Layer
Core functionality is exposed through dependency injection services, making it easy to extend and customize behavior.

### Modular Design
Components are designed to be used independently or together, providing maximum flexibility for different use cases.

## Development Workflow

### Code Quality Assurance

The extension includes comprehensive code quality tools:

| Tool | Purpose | Command |
|------|---------|---------|
| PHP-CS-Fixer | Code formatting | `composer lint:php` / `composer fix:php` |
| PHPStan | Static analysis | `composer sca:php` |
| Rector | Code modernization | `composer lint:rector` / `composer fix:rector` |
| Fractor | TypoScript modernization | `composer lint:fractor` / `composer fix:fractor` |
| EditorConfig | File formatting | `composer lint:editorconfig` / `composer fix:editorconfig` |
| Composer Normalize | JSON formatting | `composer lint:composer` / `composer fix:composer` |

### Testing

The tests run with a local PHP, DDEV is not needed. The functional tests use
SQLite (`pdo_sqlite`) by default:

```bash
composer install

# Unit and functional tests
composer test

# One suite
composer test:unit
composer test:functional

# A single test
.Build/bin/phpunit -c Tests/Build/UnitTests.xml --filter TestName
```

The DDEV setup in `.ddev/` is optional; inside DDEV the functional tests use
the MariaDB service instead (see
[Running the Tests](Documentation/Contributing/Development.rst)).

### Continuous Integration

The GitHub workflows in `.github/workflows/` install the dependencies
including the development packages, since the linters, PHPStan and PHPUnit are
dev dependencies. `composer install --no-dev` would remove them. The checks
correspond to:

```bash
composer install
composer lint
composer sca:php
composer test:unit
composer test:functional
```

## Requirements

* **TYPO3**: 13.4.0 - 14.3.99
* **PHP**: 8.3 - 8.4
* **Composer**: 2.0+

## Documentation

The documentation is in [Documentation/](Documentation/Index.rst) and is
rendered on docs.typo3.org.

* [Plugin configuration](Documentation/Configuration/Index.rst) - YAML files and PHP classes
* [Interfaces and Traits](Documentation/Developer/Index.rst) - Complete interface documentation
* [Upgrade from 6.x to 7.x](Documentation/Upgrade/UpgradeTo7.rst) - no typo3-console, `ExecuteSqlTrait` uses Doctrine DBAL
* [Upgrade from 5.x to 6.x](Documentation/Upgrade/UpgradeTo6.rst) - typo3-console 9 only
* [Contributing](CONTRIBUTING.md) - branching model, workflow and releases
* [CLAUDE.md](CLAUDE.md) - AI assistant development guide

## Contributing

Work goes to `main` through pull requests from feature branches
(`feature/{issue}-{name}`). Older major versions get `support/{major}.x`
branches if needed. See [CONTRIBUTING.md](CONTRIBUTING.md) for the branching
model, commit tags, the release steps and how to run the tests locally.

## License

GPL-2.0-or-later

## Support

For issues and feature requests, please use the project's issue tracker.
