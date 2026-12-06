..  _introduction:

============
Introduction
============

This extension provides reusable components for TYPO3 CMS extensions. It is
installed as a dependency of the extensions that use it.

..  _introduction-features:

Features
========

*   **Plugins**: configure and register plugins from YAML files in
    :file:`Configuration/Plugins` or from PHP classes, see
    :ref:`configuration`.
*   **Console commands**: argument and option classes and traits that
    configure a command from them, see :ref:`developer-commands`.
*   **SQL files**: a trait that executes an SQL file through Doctrine DBAL,
    see :ref:`developer-execute-sql`.
*   **Upgrade wizards**: traits for the ``UpgradeWizardInterface`` of TYPO3,
    see :ref:`developer-upgrade-wizards`.
*   **Log cleanup**: the schedulable command
    ``t3extension-tools:delete-logs``, see :ref:`commands-delete-logs`.

Deprecated parts that are still available in 7.x:

*   Icon registration with ``ExtensionConfiguration::registerIcons()``
    (deprecated since 6.2), register icons in
    :file:`Configuration/Icons.php` instead.
*   The example command ``t3extension-tools:example`` and the class
    ``ExampleUpgradeWizard`` (deprecated since 7.1), see
    :ref:`upgrade-7-1-examples`.

The supported TYPO3 and PHP versions are listed in
:ref:`installation-requirements`. How to work on the extension itself is
described in :ref:`contributing`.
