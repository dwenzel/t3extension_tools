<?php

declare(strict_types=1);

/*
 * This file is part of the "t3extension_tools" extension for TYPO3 CMS.
 *
 * It is free software; you can redistribute it and/or modify it under
 * the terms of the GNU General Public License, either version 2
 * of the License, or any later version (GPL-2.0-or-later).
 */

namespace DWenzel\T3extensionTools\Tests\Unit\Update;

use DWenzel\T3extensionTools\Tests\Unit\Fixtures\Upgrade\DeprecatedTableConnectionUser;
use DWenzel\T3extensionTools\Traits\Upgrade\DatabaseConnectionAwareTrait as UpgradeDatabaseConnectionAwareTrait;
use DWenzel\T3extensionTools\Update\DatabaseConnectionAwareTrait;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use TYPO3\CMS\Core\Database\Connection;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Utility\GeneralUtility;

/**
 * The deprecated trait keeps working for existing consumers.
 */
class DatabaseConnectionAwareTraitTest extends TestCase
{
    protected function tearDown(): void
    {
        GeneralUtility::purgeInstances();
        parent::tearDown();
    }

    /**
     * The deprecation is triggered once per using class only, as
     * getDatabaseConnection() is often called in loops. This is checked in
     * one test, as a second test could not see the deprecation again.
     */
    #[Test]
    public function getDatabaseConnectionReturnsConnectionAndTriggersDeprecationOnce(): void
    {
        $connection = self::createStub(Connection::class);
        foreach ([DeprecatedTableConnectionUser::TABLE, 'tx_other_table'] as $table) {
            $connectionPool = $this->createMock(ConnectionPool::class);
            $connectionPool->expects($this->once())
                ->method('getConnectionForTable')
                ->with($table)
                ->willReturn($connection);
            GeneralUtility::addInstance(ConnectionPool::class, $connectionPool);
        }
        $deprecations = [];
        set_error_handler(
            static function (int $level, string $message) use (&$deprecations): bool {
                $deprecations[] = $message;
                return true;
            },
            E_USER_DEPRECATED
        );
        $subject = new DeprecatedTableConnectionUser();

        try {
            $connections = [$subject->connection(), $subject->connection('tx_other_table')];
        } finally {
            restore_error_handler();
        }

        self::assertSame([$connection, $connection], $connections);
        self::assertSame(
            [
                DatabaseConnectionAwareTrait::class . ' (used by ' . DeprecatedTableConnectionUser::class . ')'
                . ' is deprecated since t3extension_tools 7.1 and will be removed in 8.0.'
                . ' Use ' . UpgradeDatabaseConnectionAwareTrait::class . ' instead.',
            ],
            $deprecations
        );
    }
}
