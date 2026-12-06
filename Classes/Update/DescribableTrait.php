<?php

declare(strict_types=1);

namespace DWenzel\T3extensionTools\Update;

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
 */
trait DescribableTrait
{
    /**
     * Returns the wizard title
     * @return string
     */
    public function getTitle(): string
    {
        return TypeConversion::scalarToString(static::TITLE);
    }

    /**
     * Returns the wizard identifier
     * @return string
     */
    public function getIdentifier(): string
    {
        return TypeConversion::scalarToString(static::IDENTIFIER);
    }

    /**
     * Returns the wizard's prerequisites.
     * I.e. an array of wizard class names to be
     * executed beforehand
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
