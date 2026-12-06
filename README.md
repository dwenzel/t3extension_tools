# TYPO3 Extension Tools

Reusable components for TYPO3 CMS extensions: plugin configuration and
registration from YAML files or PHP classes, building blocks for console
commands (arguments, options, configuration), traits for upgrade wizards and
a schedulable log cleanup command.

## Installation

```bash
composer require dwenzel/t3extension-tools
```

The extension is distributed mainly through Composer. Uploads to the
[TYPO3 Extension Repository](https://extensions.typo3.org/extension/t3extension_tools)
may lag behind the Composer releases.

## Supported versions

| Version | TYPO3       | PHP       |
|---------|-------------|-----------|
| 7.x     | 13.4 - 14.3 | 8.3 - 8.4 |

Upgrade notes for earlier major versions are in
[Upgrade](Documentation/Upgrade/Index.rst).

## Documentation

The documentation is written in reStructuredText in
[Documentation/](Documentation/Index.rst), for rendering on docs.typo3.org:

* [Configuration](Documentation/Configuration/Index.rst) - plugins from YAML files or PHP classes
* [Commands](Documentation/Commands/Index.rst) - console commands of the extension
* [Developer guide](Documentation/Developer/Index.rst) - use the interfaces and traits in your own extension
* [Contributing](Documentation/Contributing/Index.rst) - development, tests and code quality

## Contributing

See [CONTRIBUTING.md](CONTRIBUTING.md) for the branching model, commit tags
and releases. Please report bugs and feature requests in the
[issue tracker](https://github.com/dwenzel/t3extension_tools/issues).

## License

GPL-2.0-or-later
