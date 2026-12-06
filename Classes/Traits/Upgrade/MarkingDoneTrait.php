<?php

declare(strict_types=1);

namespace DWenzel\T3extensionTools\Traits\Upgrade;

use TYPO3\CMS\Core\Registry;
use TYPO3\CMS\Core\Utility\GeneralUtility;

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
 * Marks the using upgrade wizard as done in the registry namespace
 * `installUpdate`, keyed by the class name, as TYPO3 does.
 *
 * Usually not needed: TYPO3 marks a wizard as done after executeUpdate()
 * returned true, unless it implements RepeatableInterface. Use this trait if a
 * wizard has to mark itself as done in other cases.
 *
 * TYPO3 offers no public API for this. UpgradeWizardsService::markWizardAsDone()
 * is marked as internal and has moved from EXT:install (TYPO3 13) to EXT:core
 * (TYPO3 14), so the registry is written directly.
 *
 * This trait replaces the deprecated
 * @see \DWenzel\T3extensionTools\Update\MarkingDoneTrait
 */
trait MarkingDoneTrait
{
    protected function markWizardAsDone(): void
    {
        GeneralUtility::makeInstance(Registry::class)->set('installUpdate', static::class, 1);
    }
}
