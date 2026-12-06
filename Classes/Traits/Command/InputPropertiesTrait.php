<?php

declare(strict_types=1);

namespace DWenzel\T3extensionTools\Traits\Command;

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
trait InputPropertiesTrait
{
    /**
     * Returns the constant DEFAULT. Scalar values are converted to string
     * (e.g. 90 to '90'), as they were before strict types were declared.
     * This applies to name() and description() as well.
     */
    public static function defaultValue(): ?string
    {
        return TypeConversion::scalarToString(static::DEFAULT);
    }

    public static function name(): string
    {
        return TypeConversion::scalarToString(static::NAME);
    }

    public static function description(): string
    {
        return TypeConversion::scalarToString(static::DESCRIPTION);
    }

    /**
     * Returns the constant MODE. Numeric strings, floats and booleans are
     * converted to int, as they were before strict types were declared.
     */
    public static function mode(): ?int
    {
        return TypeConversion::numericToInt(static::MODE);
    }
}
