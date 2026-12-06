..  _upgrade-7-1:

=======================
Upgrade from 7.0 to 7.1
=======================

Version 7.1 contains no breaking changes. It deprecates one of the two trait
sets for upgrade wizards.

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

``MarkingDoneTrait`` and ``DatabaseConnectionAwareTrait``
---------------------------------------------------------

These traits in ``DWenzel\T3extensionTools\Update\`` are not deprecated and
unchanged.

``MarkingDoneTrait`` writes to the registry namespace ``installUpdate``, as
TYPO3 does. TYPO3 marks a wizard as done itself after ``executeUpdate()``
returned ``true``, unless the wizard implements ``RepeatableInterface``. The
trait is only needed if a wizard has to mark itself as done in other cases.
TYPO3 offers no public API for this: ``UpgradeWizardsService`` is internal and
has moved from EXT:install (TYPO3 13) to EXT:core (TYPO3 14).

..  _upgrade-7-1-example-upgrade-wizard:

``ExampleUpgradeWizard``
------------------------

``DWenzel\T3extensionTools\Command\ExampleUpgradeWizard`` uses
``UpgradeWizardTrait`` and the attribute
``#[UpgradeWizard('t3extensionTools_exampleUpgradeWizard')]``. It is now
registered as an upgrade wizard in installations that use this extension.
``updateNecessary()`` returns ``false``, so the wizard never changes data.
