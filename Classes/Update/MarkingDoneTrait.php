<?php

declare(strict_types=1);

namespace DWenzel\T3extensionTools\Update;

use DWenzel\T3extensionTools\Traits\Upgrade\MarkingDoneTrait as UpgradeMarkingDoneTrait;

/***************************************************************
 *  Copyright notice
 *
 *  (c) 2021 Dirk Wenzel <wenzel@cps-it.de>
 *  All rights reserved
 *
 * The GNU General Public License can be found at
 * http://www.gnu.org/copyleft/gpl.html.
 * A copy is found in the text file GPL.txt and important notices to the license
 * from the author is found in LICENSE.txt distributed with these scripts.
 * This script is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 * This copyright notice MUST APPEAR in all copies of the script!
 ***************************************************************/
/**
 * Marks the using upgrade wizard as done.
 *
 * markWizardAsDone() triggers E_USER_DEPRECATED and then calls the method of
 * the replacement trait.
 *
 * @deprecated since 7.1, will be removed in 8.0. Use
 * \DWenzel\T3extensionTools\Traits\Upgrade\MarkingDoneTrait instead. It has the
 * same method and behaviour.
 */
trait MarkingDoneTrait
{
    use UpgradeMarkingDoneTrait {
        markWizardAsDone as private markWizardAsDoneWithoutDeprecation;
    }

    protected function markWizardAsDone(): void
    {
        trigger_error(
            MarkingDoneTrait::class . ' (used by ' . static::class . ')'
            . ' is deprecated since t3extension_tools 7.1 and will be removed in 8.0.'
            . ' Use ' . UpgradeMarkingDoneTrait::class . ' instead.',
            E_USER_DEPRECATED
        );
        $this->markWizardAsDoneWithoutDeprecation();
    }
}
