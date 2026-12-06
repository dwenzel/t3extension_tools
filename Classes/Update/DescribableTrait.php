<?php

declare(strict_types=1);

namespace DWenzel\T3extensionTools\Update;

use DWenzel\T3extensionTools\Traits\Upgrade\UpgradeWizardTrait;
use DWenzel\T3extensionTools\Utility\TypeConversion;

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
 * Trait DescribableTrait
 * Provides methods for description of update wizards.
 * Scalar constant values are converted to string, as they were before
 * strict types were declared.
 *
 * getTitle() triggers E_USER_DEPRECATED. The other methods do not, so that
 * listing the wizards logs one entry per wizard only.
 *
 * @deprecated since 7.1, will be removed in 8.0. Use
 * \DWenzel\T3extensionTools\Traits\Upgrade\UpgradeWizardTrait and register the
 * wizard with the #[UpgradeWizard('identifier')] attribute. Rename the constant
 * PREREQUISITES to PRE_REQUISITES; the constant IDENTIFIER is not needed any more.
 */
trait DescribableTrait
{
    /**
     * Returns the wizard title
     * @return string
     */
    public function getTitle(): string
    {
        trigger_error(
            DescribableTrait::class . ' (used by ' . static::class . ')'
            . ' is deprecated since t3extension_tools 7.1 and will be removed in 8.0.'
            . ' Use ' . UpgradeWizardTrait::class . ' and the #[UpgradeWizard] attribute instead.',
            E_USER_DEPRECATED
        );
        return TypeConversion::scalarToString(static::TITLE);
    }

    /**
     * Returns the wizard identifier
     * TYPO3 13 and 14 read the identifier from the #[UpgradeWizard] attribute
     * and do not call this method.
     *
     * @return string
     */
    public function getIdentifier(): string
    {
        return TypeConversion::scalarToString(static::IDENTIFIER);
    }

    /**
     * Returns the wizard's prerequisites:
     * class names of prerequisites (PrerequisiteInterface), e.g.
     * DatabaseUpdatedPrerequisite::class, from the constant PREREQUISITES
     *
     * @return string[]
     */
    public function getPrerequisites(): array
    {
        return static::PREREQUISITES;
    }

    /**
     * Returns the description
     *
     * @return string
     */
    public function getDescription(): string
    {
        return TypeConversion::scalarToString(static::DESCRIPTION);
    }
}
