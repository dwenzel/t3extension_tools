<?php

declare(strict_types=1);

/*
 * This file is part of the "t3extension_tools" extension for TYPO3 CMS.
 *
 * It is free software; you can redistribute it and/or modify it under
 * the terms of the GNU General Public License, either version 2
 * of the License, or any later version (GPL-2.0-or-later).
 */

namespace DWenzel\T3extensionTools\Tests\Unit\Traits\Upgrade;

use DWenzel\T3extensionTools\Tests\Unit\Fixtures\Upgrade\TableConnectionUser;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use TYPO3\CMS\Core\Database\Connection;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Utility\GeneralUtility;

class DatabaseConnectionAwareTraitTest extends TestCase
{
    protected function tearDown(): void
    {
        GeneralUtility::purgeInstances();
        parent::tearDown();
    }

    /**
     * @return array<string, array{string|null, string}>
     */
    public static function tableDataProvider(): array
    {
        return [
            'constant TABLE by default' => [null, TableConnectionUser::TABLE],
            'given table' => ['tx_other_table', 'tx_other_table'],
        ];
    }

    #[Test]
    #[DataProvider('tableDataProvider')]
    public function getDatabaseConnectionReturnsConnectionForTable(?string $table, string $expectedTable): void
    {
        $connection = self::createStub(Connection::class);
        $connectionPool = $this->createMock(ConnectionPool::class);
        $connectionPool->expects($this->once())
            ->method('getConnectionForTable')
            ->with($expectedTable)
            ->willReturn($connection);
        GeneralUtility::addInstance(ConnectionPool::class, $connectionPool);

        self::assertSame($connection, (new TableConnectionUser())->connection($table));
    }
}
