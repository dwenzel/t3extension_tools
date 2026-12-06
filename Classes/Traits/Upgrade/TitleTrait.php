<?php

declare(strict_types=1);

namespace DWenzel\T3extensionTools\Traits\Upgrade;

use DWenzel\T3extensionTools\Utility\TypeConversion;

/***************************************************************
 *  Copyright notice
 *
 *  (c) 2022 Dirk Wenzel <wenzel@cps-it.de>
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
 * Trait TitleTrait
 *
 * Provides getTitle() method implementation for UpgradeWizardInterface.
 * Requires TITLE constant to be defined in the using class.
 * Scalar constant values are converted to string, as they were before
 * strict types were declared.
 */
trait TitleTrait
{
    /**
     * Return the speaking name of this wizard
     *
     * @return string The wizard title from TITLE constant
     */
    public function getTitle(): string
    {
        return TypeConversion::scalarToString(static::TITLE);
    }
}
