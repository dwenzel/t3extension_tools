<?php

declare(strict_types=1);

namespace DWenzel\T3extensionTools\Update;

use DWenzel\T3extensionTools\Traits\Upgrade\DatabaseConnectionAwareTrait as UpgradeDatabaseConnectionAwareTrait;
use TYPO3\CMS\Core\Database\Connection;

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
 * Provides the database connection for a table.
 *
 * getDatabaseConnection() triggers E_USER_DEPRECATED on the first call per
 * using class only, as it is often called in loops. It then calls the method
 * of the replacement trait.
 *
 * @deprecated since 7.1, will be removed in 8.0. Use
 * \DWenzel\T3extensionTools\Traits\Upgrade\DatabaseConnectionAwareTrait
 * instead. It has the same method and behaviour.
 */
trait DatabaseConnectionAwareTrait
{
    use UpgradeDatabaseConnectionAwareTrait {
        getDatabaseConnection as private getDatabaseConnectionWithoutDeprecation;
    }

    /**
     * @param mixed $table Table name, defaults to the constant TABLE
     */
    protected function getDatabaseConnection(mixed $table = self::TABLE): Connection
    {
        static $deprecationTriggered = false;
        if (!$deprecationTriggered) {
            $deprecationTriggered = true;
            trigger_error(
                DatabaseConnectionAwareTrait::class . ' (used by ' . static::class . ')'
                . ' is deprecated since t3extension_tools 7.1 and will be removed in 8.0.'
                . ' Use ' . UpgradeDatabaseConnectionAwareTrait::class . ' instead.',
                E_USER_DEPRECATED
            );
        }
        return $this->getDatabaseConnectionWithoutDeprecation($table);
    }
}
