<?php

declare(strict_types=1);

namespace DWenzel\T3extensionTools\Configuration;

/***************************************************************
 *  Copyright notice
 *
 *  (c) 2019 Dirk Wenzel <wenzel@cps-it.de>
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
 * Constants of this extension: the extension key and common array keys.
 *
 * Despite its name, this is a class and not an interface: it cannot be
 * implemented. Reference the constants (SettingsInterface::EXTENSION_KEY)
 * or extend the class. The name is kept for backwards compatibility.
 */
class SettingsInterface
{
    public const EXTENSION_KEY = 't3extension_tools';
    public const SETTINGS = 'settings';
    public const CACHE = 'cache';
    public const NOT_CACHEABLE = 'notCacheable';
}
