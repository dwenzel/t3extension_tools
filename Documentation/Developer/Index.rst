..  _developer:

===============
Developer Guide
===============

This chapter describes how to use the interfaces and traits of this extension
in your own extension.

Most features come as an interface and a trait: the interface is the
contract that the services of this extension or TYPO3 rely on, the trait
implements it, usually by reading constants or properties of your class.

The examples are taken from the fixture extensions in
:file:`Tests/Functional/Fixtures/Extensions/` of this repository, which the
functional and unit tests use. The test ``DocumentationExamplesTest`` checks
that each example is an unchanged part of its fixture file. The fixtures use
the namespace ``DWenzel\T3extensionTools\TestExamples\`` or
``DWenzel\T3extensionTools\TestPlugins\``; use the namespace of your
extension instead. The PHP examples omit ``<?php``, the ``strict_types``
declaration and the license header of the fixture files.

..  card-grid::
    :columns: 1
    :columns-md: 2
    :gap: 4
    :class: pb-4
    :card-height: 100

    ..  card:: :ref:`Console commands <developer-commands>`

        Argument and option classes, ``ConfigureTrait``.

    ..  card:: :ref:`Executing SQL files <developer-execute-sql>`

        ``ExecuteSqlTrait``: constants, exit codes and supported SQL.

    ..  card:: :ref:`Upgrade wizards <developer-upgrade-wizards>`

        Traits for the ``UpgradeWizardInterface`` of TYPO3.

    ..  card:: :ref:`Plugin classes <developer-plugin-classes>`

        How PHP plugin classes are collected and processed.

    ..  card:: :ref:`Interfaces and traits <developer-reference>`

        List of all interfaces and traits with links to the source.

..  toctree::
    :titlesonly:
    :hidden:

    Commands
    ExecuteSql
    UpgradeWizards
    PluginClasses
    Reference
