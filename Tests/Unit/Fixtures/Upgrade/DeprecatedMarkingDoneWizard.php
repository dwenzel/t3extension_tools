<?php

declare(strict_types=1);

/*
 * This file is part of the "t3extension_tools" extension for TYPO3 CMS.
 *
 * It is free software; you can redistribute it and/or modify it under
 * the terms of the GNU General Public License, either version 2
 * of the License, or any later version (GPL-2.0-or-later).
 */

namespace DWenzel\T3extensionTools\Tests\Unit\Fixtures\Upgrade;

use DWenzel\T3extensionTools\Update\MarkingDoneTrait;

/**
 * Uses the deprecated MarkingDoneTrait.
 */
class DeprecatedMarkingDoneWizard
{
    use MarkingDoneTrait;

    public function markAsDone(): void
    {
        $this->markWizardAsDone();
    }
}
