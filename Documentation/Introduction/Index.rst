..  _introduction:

============
Introduction
============

A comprehensive toolkit for TYPO3 CMS extension development, providing reusable
components, interfaces, and development tools to streamline extension creation
and maintenance.

..  _introduction-features:

Features
========

Core Components
---------------

*   **Plugin Registration**: Automated plugin configuration and registration
    services
*   **Console Commands**: Extensible command framework with modular
    argument/option handling
*   **Configuration Management**: Interfaces and services for extension
    configuration
*   **Upgrade Wizards**: Traits for TYPO3 version migration support
*   **Icon Registration**: Utilities for bitmap and SVG icon registration
    (deprecated since 6.2, use :file:`Configuration/Icons.php`)

Development Tools
-----------------

*   **Code Quality**: Comprehensive linting and formatting tools
    (PHP-CS-Fixer, PHPStan, Rector)
*   **Testing**: PHPUnit integration with TYPO3 Testing Framework
*   **Documentation**: Automated code analysis and interface documentation
*   **Standards Compliance**: TYPO3 coding standards enforcement

..  _introduction-architecture:

Architecture
============

Interface-Trait Pattern
-----------------------

Each major feature provides both an interface and a corresponding trait
implementation, allowing for flexible integration while maintaining strict
contracts. See :ref:`Interfaces and traits <developer>`.

Service Layer
-------------

Core functionality is exposed through dependency injection services, making it
easy to extend and customize behavior.

Modular Design
--------------

Components are designed to be used independently or together, providing
maximum flexibility for different use cases.
