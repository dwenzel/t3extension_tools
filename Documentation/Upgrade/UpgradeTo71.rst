..  _upgrade-7-1:

=======================
Upgrade from 7.0 to 7.1
=======================

Version 7.1 contains no breaking changes. It deprecates one of the two trait
sets for upgrade wizards and moves the remaining traits from
``DWenzel\T3extensionTools\Update\`` to
``DWenzel\T3extensionTools\Traits\Upgrade\``. It also deprecates the
example command, the example upgrade wizard and the ``SHORTCUT`` constants of
the arguments of ``delete-logs``. Two bugfixes change the
command ``t3extension-tools:delete-logs``: how it resolves relative ``var/``
directories, see :ref:`upgrade-7-1-delete-logs-var-paths`, and which
directories it accepts, see :ref:`upgrade-7-1-delete-logs-parent-paths`.
Plugin classes with an empty or unsupported plugin type no longer stop TYPO3
from booting. The FlexForm of a ``list_type`` plugin is ignored with a
warning, see :ref:`upgrade-7-1-list-type-flexform`.

..  _upgrade-7-1-plugin-type:

Plugin type of PHP plugin classes
=================================

``PluginConfigurationService`` and ``PluginRegistrationService`` check the
plugin type of each plugin class (see
:ref:`configuration-php-plugins-type`):

*   An empty type (``getPluginType()`` returns ``''``) means ``CType``
    (content element) in TYPO3 13.4 and 14. Before, TYPO3 threw an exception
    while :file:`ext_localconf.php` was loaded. In TYPO3 13.4,
    ``ExtensionUtility::configurePlugin()`` uses ``list_type`` if no type is
    given; the services use ``CType`` instead, as ``list_type`` is deprecated
    in TYPO3 13 and removed in TYPO3 14.
*   A plugin with an unsupported type (``list_type`` in TYPO3 14, any value
    other than ``CType`` and ``list_type`` in TYPO3 13.4) is skipped: it is
    neither configured nor registered, and an error naming the plugin class
    and the allowed values is logged. Before, TYPO3 threw an exception and
    could not boot.

Plugin classes with a valid type are configured and registered as before.
Check the TYPO3 log for the errors after the update.

..  _upgrade-7-1-list-type-flexform:

FlexForm of ``list_type`` plugins
=================================

In TYPO3 13.4 the FlexForm of a plugin was registered for the record type
of its ``CType``. TYPO3 did not show the FlexForm of a ``list_type`` plugin,
which uses the record type ``list``.

The FlexForm of such a plugin is now ignored, and a warning naming the
plugin class or the YAML file is logged (see
:ref:`configuration-php-plugins-flexform` and
:ref:`configuration-yaml-plugins-flexform`). The plugin is configured and
registered as before, existing content elements keep working.

For subclass authors: the protected method
``YamlPluginRegistrationService::findAndParsePluginConfigurations()`` now
returns the configurations keyed by file path. A subclass that returns a list
keeps working; the warning then names the plugin class instead of the file.

FlexForms need content element (``CType``) plugins. To use the FlexForm,
change the plugin to ``CType`` and migrate its content elements with an
upgrade wizard based on ``AbstractListTypeToCTypeUpdate`` of TYPO3. TYPO3 14
rejects ``list_type`` plugins in any case.

..  _upgrade-7-1-controller-actions-type:

Type of controller actions
==========================

``PluginConfigurationInterface::getControllerActions()`` and
``getNonCacheableControllerActions()`` now declare
``array<string, string|string[]>`` instead of ``array<string, string>``: the
actions of a controller are a comma-separated string or a list of strings, as
TYPO3 accepts both. Only the docblocks changed. Classes implementing the
interface with the narrower type are not affected. Code that calls these
methods and expects a string may get a new static analysis error; handle both
forms there.

..  _upgrade-7-1-upgrade-wizard-traits:

Upgrade wizard traits
=====================

There were two sets of traits for upgrade wizards. The traits in
``DWenzel\T3extensionTools\Traits\Upgrade\`` are kept:

*   ``UpgradeWizardTrait`` (uses the three traits below)
*   ``TitleTrait`` (constant ``TITLE``)
*   ``DescriptionTrait`` (constant ``DESCRIPTION``)
*   ``PrerequisitesTrait`` (constant ``PRE_REQUISITES``)

They implement the methods of ``UpgradeWizardInterface`` of TYPO3 13 and 14.
The identifier of a wizard is not part of this interface any more; it is
given by the ``#[UpgradeWizard]`` attribute.

``TitleTrait`` and ``DescriptionTrait`` convert scalar constant values (e.g.
an ``int``) to string, as ``DescribableTrait`` already did. Before, such a
value caused a type error.

..  _upgrade-7-1-describable-trait:

Deprecated: ``DescribableTrait``
--------------------------------

``DWenzel\T3extensionTools\Update\DescribableTrait`` is deprecated and will be
removed in 8.0. It keeps working in 7.x. Its method ``getTitle()`` triggers
``E_USER_DEPRECATED``, so TYPO3 writes an entry to the deprecation log, if
that log is enabled.

..  list-table::
    :header-rows: 1

    *   - ``DescribableTrait`` (deprecated)
        - Replacement

    *   - ``use DescribableTrait;``
        - ``use UpgradeWizardTrait;``

    *   - Constant ``TITLE``
        - Constant ``TITLE`` (unchanged)

    *   - Constant ``DESCRIPTION``
        - Constant ``DESCRIPTION`` (unchanged)

    *   - Constant ``PREREQUISITES``
        - Constant ``PRE_REQUISITES``

    *   - Constant ``IDENTIFIER`` and method ``getIdentifier()``
        - Attribute ``#[UpgradeWizard('identifier')]``

Example of a migrated wizard:

..  code-block:: php

    <?php
    use DWenzel\T3extensionTools\Traits\Upgrade\UpgradeWizardTrait;
    use TYPO3\CMS\Install\Attribute\UpgradeWizard;
    use TYPO3\CMS\Install\Updates\DatabaseUpdatedPrerequisite;
    use TYPO3\CMS\Install\Updates\UpgradeWizardInterface;

    #[UpgradeWizard('myExtension_myUpgradeWizard')]
    final class MyUpgradeWizard implements UpgradeWizardInterface
    {
        use UpgradeWizardTrait;

        public const TITLE = 'My Extension Upgrade';
        public const DESCRIPTION = 'Upgrades my extension data to the latest format';
        public const PRE_REQUISITES = [
            DatabaseUpdatedPrerequisite::class,
        ];

        public function executeUpdate(): bool
        {
            return true;
        }

        public function updateNecessary(): bool
        {
            return false;
        }
    }

The attribute registers the wizard if the class is autoconfigured in
:file:`Configuration/Services.yaml`. A registration in
:file:`ext_localconf.php` is not needed.

The attribute and interfaces in ``TYPO3\CMS\Install\`` work in TYPO3 13 and
14. TYPO3 14 deprecates them in favour of
``TYPO3\CMS\Core\Attribute\UpgradeWizard`` and ``TYPO3\CMS\Core\Upgrades\``.

..  _upgrade-7-1-other-update-traits:

Moved: ``MarkingDoneTrait`` and ``DatabaseConnectionAwareTrait``
----------------------------------------------------------------

These traits have moved from ``DWenzel\T3extensionTools\Update\`` to
``DWenzel\T3extensionTools\Traits\Upgrade\``, next to the other upgrade
wizard traits. Their methods and behaviour are unchanged, except that a
scalar ``TABLE`` constant is now converted to string (see below).

The old names are deprecated and will be removed in 8.0. They keep working in
7.x and use the new traits. They trigger ``E_USER_DEPRECATED``, so TYPO3
writes an entry to the deprecation log, if that log is enabled:

*   ``markWizardAsDone()`` of the old ``MarkingDoneTrait`` on each call.
*   ``getDatabaseConnection()`` of the old ``DatabaseConnectionAwareTrait`` on
    the first call per using class only, as it is often called in loops.

..  list-table::
    :header-rows: 1

    *   - Deprecated
        - Replacement

    *   - ``DWenzel\T3extensionTools\Update\MarkingDoneTrait``
        - ``DWenzel\T3extensionTools\Traits\Upgrade\MarkingDoneTrait``

    *   - ``DWenzel\T3extensionTools\Update\DatabaseConnectionAwareTrait``
        - ``DWenzel\T3extensionTools\Traits\Upgrade\DatabaseConnectionAwareTrait``

To migrate, change the ``use`` statement of the trait:

..  code-block:: php

    <?php
    // Before
    use DWenzel\T3extensionTools\Update\DatabaseConnectionAwareTrait;
    use DWenzel\T3extensionTools\Update\MarkingDoneTrait;

    // After
    use DWenzel\T3extensionTools\Traits\Upgrade\DatabaseConnectionAwareTrait;
    use DWenzel\T3extensionTools\Traits\Upgrade\MarkingDoneTrait;

Do not use an old and a new trait of the same name in one class: both define
the same method, and PHP reports a collision.

``DatabaseConnectionAwareTrait`` converts a scalar value of the constant
``TABLE`` (e.g. an ``int``) to string, as the other traits do.

``MarkingDoneTrait`` writes to the registry namespace ``installUpdate``, as
TYPO3 does. TYPO3 marks a wizard as done itself after ``executeUpdate()``
returned ``true``, unless the wizard implements ``RepeatableInterface``. The
trait is only needed if a wizard has to mark itself as done in other cases.
TYPO3 offers no public API for this: ``UpgradeWizardsService`` is internal and
has moved from EXT:install (TYPO3 13) to EXT:core (TYPO3 14).

..  _upgrade-7-1-examples:

Deprecated: example command and example upgrade wizard
======================================================

The example classes in ``DWenzel\T3extensionTools\Command\`` are deprecated
and will be removed in 8.0. They keep working in 7.x.

..  list-table::
    :header-rows: 1

    *   - Deprecated
        - Replacement

    *   - ``ExampleCommand`` (console command ``t3extension-tools:example``)
        - A command of your own that uses ``ExecuteSqlTrait`` and the other
          command traits, see :ref:`Interfaces and traits
          <developer-command-system>`

    *   - ``ExampleUpgradeWizard``
        - An upgrade wizard of your own that uses ``UpgradeWizardTrait``, see
          the example in :ref:`upgrade-7-1-describable-trait`

..  _upgrade-7-1-example-command:

``ExampleCommand``
------------------

The command ``t3extension-tools:example`` executes
:file:`EXT:t3extension_tools/Resources/Private/SQL/example.sql`, which
contains a comment only. When it runs, it prints a deprecation notice and
triggers ``E_USER_DEPRECATED``, so TYPO3 writes an entry to the deprecation
log, if that log is enabled. The notice is written to standard error, so the
standard output of the command is unchanged. Like the other messages of the
command, it is not shown with ``--quiet``. Its exit codes are unchanged.

Remove calls of the command from scripts (it is not schedulable, so no
scheduler task uses it). A class that extends ``ExampleCommand`` has to
extend ``Command`` and use the traits itself, as ``ExampleCommand`` does.

..  _upgrade-7-1-example-upgrade-wizard:

``ExampleUpgradeWizard``
------------------------

``DWenzel\T3extensionTools\Command\ExampleUpgradeWizard`` uses
``UpgradeWizardTrait``. It is an example only and is not registered as an
upgrade wizard, so it does not appear in installations that use this
extension. It does not trigger ``E_USER_DEPRECATED``. Its docblock shows the
``#[UpgradeWizard]`` attribute that a real wizard needs.

..  _upgrade-7-1-delete-logs-var-paths:

``delete-logs``: relative ``var/`` directories
==============================================

The command ``t3extension-tools:delete-logs`` resolved only the exact
directory ``var/log`` (the default) against the TYPO3 var path. Any other
relative directory was resolved against the public path, so ``var/log/archive``
became :file:`public/var/log/archive` in a Composer installation.

Relative directories starting with ``var/``, and ``var`` itself, are now
resolved against the TYPO3 var path (``Environment::getVarPath()``). This is
:file:`var` in a Composer installation and :file:`typo3temp/var` in a legacy
installation:

..  list-table::
    :header-rows: 1

    *   - Argument ``directory``
        - Resolved path (Composer installation)

    *   - ``var/log`` (default) or ``var/log/``
        - :file:`var/log`

    *   - ``var/log/archive``
        - :file:`var/log/archive` (before: :file:`public/var/log/archive`)

    *   - ``fileadmin/logs``
        - :file:`public/fileadmin/logs` (unchanged)

    *   - ``/srv/logs``
        - :file:`/srv/logs` (unchanged)

All other relative directories are resolved against the public path as
before, and absolute paths are used as given. The directory must still be an
allowed path. If you have used a directory below :file:`public/var/`, give its
absolute path instead.

A directory starting with ``var/`` must stay inside the var path. Its
``.`` and ``..`` segments are resolved against the var path, so
``var/log/../cache`` is accepted. A directory that leads out of the var path,
e.g. ``var/..`` or ``var/../fileadmin``, is rejected with
``Invalid log file path`` and exit code ``1``, and no file is deleted. Use the
absolute path for such a directory.

The protected method ``DeleteLogs::determineAbsoluteDirectoryPath()`` now
returns ``?string`` instead of ``string``; ``null`` stands for such a rejected
directory. Subclasses that call ``parent::determineAbsoluteDirectoryPath()``
must handle ``null``.

..  _upgrade-7-1-delete-logs-parent-paths:

``delete-logs``: relative paths out of the public directory
===========================================================

The command ``t3extension-tools:delete-logs`` accepted a directory if it was
inside one of the paths in
:php:`$GLOBALS['TYPO3_CONF_VARS']['BE']['lockRootPath']`, without checking the
path for ``..``. If ``lockRootPath`` contained the public directory or one of
its parents, a relative directory like ``..`` resolved to
:file:`<public directory>/..` and was accepted.

The directory is now checked with ``GeneralUtility::isAllowedAbsPath()`` only.
This check includes the paths in ``lockRootPath``. Relative directories that
lead out of the public directory, e.g. ``..`` or ``var/../..``, are rejected;
absolute paths are normalised before the check. A rejected directory ends with
``Invalid log file path`` and exit code ``1``, and no file is deleted. If you
need a directory outside of the public directory, give its absolute path.
Directories inside the project directory or inside a path in ``lockRootPath``
are accepted as before.

..  _upgrade-7-1-delete-logs-argument-shortcuts:

Deprecated: ``SHORTCUT`` of the ``delete-logs`` arguments
=========================================================

The constant ``SHORTCUT`` of the following classes is deprecated and will be
removed in 8.0:

*   ``DWenzel\T3extensionTools\Command\Argument\AgeArgument``
*   ``DWenzel\T3extensionTools\Command\Argument\DirectoryArgument``
*   ``DWenzel\T3extensionTools\Command\Argument\FilePatternArgument``

Console arguments have no shortcut, so the constants never had an effect. The
arguments of ``t3extension-tools:delete-logs`` are positional and are not
changed. Remove references to these constants from your code; there is no
replacement.
