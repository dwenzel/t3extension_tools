# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Information
- TYPO3 CMS extension targeting TYPO3 13.4 and 14.3, PHP 8.3+
- Extension key: `t3extension_tools`
- Composer package: `dwenzel/t3extension-tools`
- License: GPL-2.0-or-later
- Provides reusable tools and patterns for TYPO3 extension development

## Build Commands
- Run tests: `composer test` (unit and functional), `composer test:unit`, `composer test:functional`
- Functional tests use SQLite (`pdo_sqlite`) by default, DDEV is not needed
- Run single test: `.Build/bin/phpunit -c Tests/Build/UnitTests.xml --filter TestName`
- Install dependencies: `composer install`
- Autoload generation: `composer dump-autoload`

## Code Quality Commands
- Lint all: `composer lint` (includes composer, editorconfig, PHP, rector, fractor)
- Fix all: `composer fix` (fixes composer, editorconfig, PHP, rector, fractor)
- Static Analysis: `composer sca:php` (PHPStan level 6)
- Code Quality: `composer lint:fractor` and `composer lint:rector`

### Individual Commands
- Lint PHP: `composer lint:php`
- Fix PHP: `composer fix:php`
- Lint Composer: `composer lint:composer`
- Fix Composer: `composer fix:composer`
- Lint EditorConfig: `composer lint:editorconfig`
- Fix EditorConfig: `composer fix:editorconfig`
- Lint Rector: `composer lint:rector`
- Fix Rector: `composer fix:rector`
- Lint Fractor: `composer lint:fractor`
- Fix Fractor: `composer fix:fractor`

## Project Architecture
The extension follows a modular, trait-based architecture providing reusable components:

### Core Features
- **Plugin Registration**: Services and traits for registering TYPO3 plugins
- **Console Commands**: Extensible command framework with argument and option handling
- **Configuration Management**: Interfaces and services for extension configuration
- **Upgrade Wizards**: Traits for TYPO3 upgrade wizard implementation

### Directory Structure
- `Classes/Command/` - Console command implementations and interfaces
  - `Argument/` - Command argument definitions
  - `Option/` - Command option definitions
- `Classes/Configuration/` - Plugin and extension configuration services
- `Classes/Service/` - Core services (PluginConfigurationService, PluginRegistrationService)
- `Classes/Traits/` - Reusable traits organized by functionality
  - `Command/` - Command-related traits
  - `Upgrade/` - Upgrade wizard traits
  - `UnitTests/` - Testing utilities
- `Classes/Update/` - Update/migration related traits
- `Tests/Unit/` - PHPUnit test classes

### Key Architectural Patterns
- **Interface-Trait Pattern**: Each major feature has both an interface and corresponding trait implementation
- **Service Layer**: Core functionality exposed through DI services
- **Command Pattern**: Extensible console commands with modular argument/option handling
- **Configuration as Code**: Plugin registration and configuration through PHP services

### Console Commands
- `t3extension-tools:example` - Example command showing usage patterns (deprecated since 7.1, removed in 8.0)
- `t3extension-tools:delete-logs` - Schedulable log cleanup command

## Usage Patterns
This extension is designed to be used as a dependency in other TYPO3 extensions:

1. **Plugin Registration**: Use `PluginConfigurationInterface` and `PluginRegistrationInterface` with corresponding traits; set `$extensionName`, `$pluginName`, `$pluginType`, `$controllerActions`, `$nonCacheableControllerActions` and tag the class with `t3extensionTools.pluginConfiguration` (plus `t3extensionTools.pluginRegistration` for backend registration)
2. **Console Commands**: Extend `Symfony\Component\Console\Command\Command`, implement `ArgumentAwareInterface`/`OptionAwareInterface` and use `ConfigureTrait`, which adds the arguments/options from `getArguments()`/`getOptions()` (static `$argumentsToConfigure`/`$optionsToConfigure`); register with the `console.command` tag
3. **Configuration**: `SettingsInterface` is a class with constants (extension key, array keys), not an interface; reference or extend it
4. **Upgrade Wizards**: Use upgrade wizard traits for TYPO3 version migrations

## Testing
- PHPUnit configuration: `Tests/Build/UnitTests.xml`
- Test namespace: `DWenzel\T3extensionTools\Tests\Unit`
- Coverage reporting configured for `Classes/` directory
- Includes utilities for testing like `ResetSingletonInstancesMacro`

## Dependency Injection
- Services configured in `Configuration/Services.yaml`
- Uses TYPO3's autowiring and autoconfiguration
- Tagged services for plugin configuration and registration
- Console commands registered with appropriate tags

## Development Tools Configuration
- **PHP-CS-Fixer**: `.php-cs-fixer.dist.php` - TYPO3 coding standards configuration
- **PHPStan**: `phpstan.neon` - Static analysis at level 6
- **Rector**: `rector.php` - PHP and TYPO3 code modernization and migration
- **Fractor**: `fractor.php` - TypoScript code modernization
- **EditorConfig**: `.editorconfig` - Consistent code formatting across editors

### Tool Versions
- PHP-CS-Fixer: Uses TYPO3 coding standards package
- PHPStan: Level 6 analysis with memory limit of 1GB
- Rector: TYPO3-specific rules for code quality and migration to TYPO3 v13
- Fractor: TypoScript modernization with proper indentation (2 spaces)
- EditorConfig: Multi-format support (PHP, TypoScript, YAML, JSON, etc.)

## Code Style
- Follow TYPO3 coding standards enforced by PHP-CS-Fixer
- PSR-4 autoloading: `DWenzel\T3extensionTools\`
- Extensive use of interfaces and traits for modularity
- GPL-2.0-or-later license headers required on all files
- PHP 8.3+ features encouraged (strict types, return types, etc.)
- 4-space indentation for PHP, 2-space for TypoScript/YAML

## Contributing
- See `CONTRIBUTING.md` for branching model, commit tags and release steps
- Documentation: reStructuredText in `Documentation/`, rendered on docs.typo3.org; CI workflow `documentation.yml` renders it with `--minimal-test`
- Branches: `main` (default), `support/{major}.x` for older major versions, `feature/{issue}-{name}` for all work
- Pull requests target `main` (or a support branch); there are no `master` or `develop` branches
- Commit tags: `[FEATURE]` `[TASK]` `[BUGFIX]` `[DOC]` `[CI]` `[SECURITY]` `[RELEASE]`, `[!!!]` prefix for breaking changes
- `ChangeLog` is written in the release pull request; keep its format, `release.yml` and `publish-ter.yml` parse it
