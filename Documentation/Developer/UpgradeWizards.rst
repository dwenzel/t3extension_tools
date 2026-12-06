..  _developer-upgrade-wizards:

===============
Upgrade Wizards
===============

The traits in ``DWenzel\T3extensionTools\Traits\Upgrade\`` implement parts
of ``TYPO3\CMS\Install\Updates\UpgradeWizardInterface`` (TYPO3 13.4 and 14)
and provide helpers for upgrade wizards. The deprecated traits in
``DWenzel\T3extensionTools\Update\`` and their replacements are listed in
:ref:`upgrade-7-1-upgrade-wizard-traits`.

..  contents:: Table of Contents
    :local:
    :depth: 1

..  _developer-upgrade-wizards-trait:

``UpgradeWizardTrait``
======================

``UpgradeWizardTrait`` implements ``getTitle()``, ``getDescription()`` and
``getPrerequisites()`` of the interface. It uses three traits, which can also
be used alone:

..  list-table::
    :header-rows: 1

    *   - Trait
        - Method
        - Returns the constant

    *   - ``TitleTrait``
        - ``getTitle()``
        - ``TITLE``
    *   - ``DescriptionTrait``
        - ``getDescription()``
        - ``DESCRIPTION``
    *   - ``PrerequisitesTrait``
        - ``getPrerequisites()``
        - ``PRE_REQUISITES``, a list of class names of prerequisites, e.g.
          ``DatabaseUpdatedPrerequisite::class``; may be empty

The constants must be defined in the wizard class. Scalar values of
``TITLE`` and ``DESCRIPTION`` are converted to string. Your class implements
``executeUpdate()`` and ``updateNecessary()``:

..  example-source: Tests/Functional/Fixtures/Extensions/test_examples/Classes/Upgrade/NoopUpgradeWizard.php

..  code-block:: php
    :caption: Upgrade wizard class

    namespace DWenzel\T3extensionTools\TestExamples\Upgrade;

    use DWenzel\T3extensionTools\Traits\Upgrade\UpgradeWizardTrait;
    use TYPO3\CMS\Install\Updates\DatabaseUpdatedPrerequisite;
    use TYPO3\CMS\Install\Updates\UpgradeWizardInterface;

    /**
     * Upgrade wizard using UpgradeWizardTrait. Not registered: it has no
     * #[UpgradeWizard] attribute.
     */
    final class NoopUpgradeWizard implements UpgradeWizardInterface
    {
        use UpgradeWizardTrait;

        public const TITLE = 'Fixture upgrade wizard';
        public const DESCRIPTION = 'Upgrade wizard of the fixture extension';

        /**
         * @var string[]
         */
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

The unit test ``Tests/Unit/Traits/Upgrade/UpgradeWizardTraitTest.php``
covers this class.

..  _developer-upgrade-wizards-registration:

Registration
============

The fixture class is not registered, so that it does not appear in the
tests. A wizard of your extension needs the attribute
``#[UpgradeWizard('myExtension_myUpgradeWizard')]``
(``TYPO3\CMS\Install\Attribute\UpgradeWizard``) on the class, with an
identifier that is unique in the installation. The identifier is not part of
the interface any more. The attribute registers the wizard if the class is
autoconfigured in :file:`Configuration/Services.yaml`, e.g. by the usual
``resource: '../Classes/*'`` entry with ``autoconfigure: true``. A
registration in :file:`ext_localconf.php` is not needed.

TYPO3 marks a wizard as done after ``executeUpdate()`` returned ``true``,
unless the wizard implements ``RepeatableInterface``.

The attribute and interfaces in ``TYPO3\CMS\Install\`` work in TYPO3 13.4
and 14. TYPO3 14 deprecates them in favour of
``TYPO3\CMS\Core\Attribute\UpgradeWizard`` and ``TYPO3\CMS\Core\Upgrades\``.

..  _developer-upgrade-wizards-helpers:

Helpers
=======

``DatabaseConnectionAwareTrait``
    ``getDatabaseConnection(mixed $table = self::TABLE): Connection`` returns
    the connection of TYPO3 for a table (``ConnectionPool``
    ``getConnectionForTable()``). Without an argument it uses the constant
    ``TABLE`` of the wizard class, which must then be defined. A scalar
    value is converted to string.

``MarkingDoneTrait``
    ``markWizardAsDone()`` marks the wizard as done in the registry, as
    TYPO3 does. Usually not needed, see above. Use it only if a wizard has to
    mark itself as done in other cases; the details are in
    :ref:`upgrade-7-1-other-update-traits`.

Both methods are ``protected``.
