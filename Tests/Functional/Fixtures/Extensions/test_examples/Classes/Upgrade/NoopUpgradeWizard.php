<?php

declare(strict_types=1);

/*
 * This file is part of the "t3extension_tools" extension for TYPO3 CMS.
 *
 * It is free software; you can redistribute it and/or modify it under
 * the terms of the GNU General Public License, either version 2
 * of the License, or any later version (GPL-2.0-or-later).
 */

// Example in Documentation/Developer/UpgradeWizards.rst, checked by
// DocumentationExamplesTest: keep both in sync.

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
