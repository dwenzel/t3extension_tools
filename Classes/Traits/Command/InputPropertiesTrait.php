<?php

declare(strict_types=1);

namespace DWenzel\T3extensionTools\Traits\Command;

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
     */
    public static function defaultValue(): ?string
    {
        $default = static::DEFAULT;

        return is_scalar($default) ? (string)$default : $default;
    }

    public static function name(): string
    {
        return static::NAME;
    }

    public static function description(): string
    {
        return static::DESCRIPTION;
    }

    public static function mode(): ?int
    {
        return static::MODE;
    }
}
