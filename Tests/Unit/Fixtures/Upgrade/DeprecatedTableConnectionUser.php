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

use DWenzel\T3extensionTools\Update\DatabaseConnectionAwareTrait;
use TYPO3\CMS\Core\Database\Connection;

/**
 * Uses the deprecated DatabaseConnectionAwareTrait.
 */
class DeprecatedTableConnectionUser
{
    use DatabaseConnectionAwareTrait;

    public const TABLE = 'tx_default_table';

    public function connection(?string $table = null): Connection
    {
        return $table === null ? $this->getDatabaseConnection() : $this->getDatabaseConnection($table);
    }
}
