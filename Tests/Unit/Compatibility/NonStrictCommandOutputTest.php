<?php

declare(strict_types=1);

/*
 * This file is part of the "t3extension_tools" extension for TYPO3 CMS.
 *
 * It is free software; you can redistribute it and/or modify it under
 * the terms of the GNU General Public License, either version 2
 * of the License, or any later version (GPL-2.0-or-later).
 */

namespace DWenzel\T3extensionTools\Tests\Unit\Compatibility;

use Doctrine\DBAL\Exception as DbalException;
use Doctrine\DBAL\Platforms\AbstractMySQLPlatform;
use DWenzel\T3extensionTools\Command\Argument\AgeArgument;
use DWenzel\T3extensionTools\Command\Argument\DirectoryArgument;
use DWenzel\T3extensionTools\Command\Argument\FilePatternArgument;
use DWenzel\T3extensionTools\Command\Option\ConnectionOption;
use DWenzel\T3extensionTools\Tests\Unit\Fixtures\NonStrict\IntMessageDeleteLogs;
use DWenzel\T3extensionTools\Tests\Unit\Fixtures\NonStrict\IntMessageSqlCommand;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\Console\Output\BufferedOutput;
use TYPO3\CMS\Core\Database\Connection;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Utility\GeneralUtility;

/**
 * The commands declare strict types. Message constants of consuming classes
 * with other scalar types are converted before they are written to the
 * console.
 */
class NonStrictCommandOutputTest extends TestCase
{
    protected function tearDown(): void
    {
        GeneralUtility::purgeInstances();
        parent::tearDown();
    }

    #[Test]
    public function executeSqlWritesStartingMessageAndMissingConnectionError(): void
    {
        $this->addConnectionPool(null);

        $output = $this->runSqlCommand('missing');

        self::assertStringContainsString('6701', $output);
        self::assertStringContainsString('6702', $output);
    }

    #[Test]
    public function executeSqlWritesSuccessMessage(): void
    {
        $connection = self::createStub(Connection::class);
        $connection->method('getDatabasePlatform')
            ->willReturn(self::createStub(AbstractMySQLPlatform::class));
        $connection->method('executeStatement')->willReturn(1);
        $this->addConnectionPool($connection);

        self::assertStringContainsString('6704', $this->runSqlCommand('Default'));
    }

    #[Test]
    public function executeSqlWritesExecutionFailedError(): void
    {
        $connection = self::createStub(Connection::class);
        $connection->method('getDatabasePlatform')
            ->willReturn(self::createStub(AbstractMySQLPlatform::class));
        $connection->method('executeStatement')
            ->willThrowException(new class ('failed') extends \RuntimeException implements DbalException {});
        $this->addConnectionPool($connection);

        self::assertStringContainsString('6703', $this->runSqlCommand('Default'));
    }

    #[Test]
    public function deleteLogsWritesStartingMessage(): void
    {
        $output = new BufferedOutput();
        (new IntMessageDeleteLogs('test'))->run(
            new ArrayInput([
                FilePatternArgument::NAME => '/\.log$/',
                AgeArgument::NAME => '1',
                DirectoryArgument::NAME => '/does-not-exist-67',
            ]),
            $output
        );

        self::assertStringContainsString('6705', $output->fetch());
    }

    private function addConnectionPool(?Connection $connection): void
    {
        $connectionPool = self::createStub(ConnectionPool::class);
        $connectionPool->method('getConnectionNames')->willReturn(['Default']);
        if ($connection instanceof Connection) {
            $connectionPool->method('getConnectionByName')->willReturn($connection);
        }
        GeneralUtility::addInstance(ConnectionPool::class, $connectionPool);
    }

    private function runSqlCommand(string $connectionName): string
    {
        $output = new BufferedOutput();
        (new IntMessageSqlCommand('test'))->run(
            new ArrayInput(['--' . ConnectionOption::NAME => $connectionName]),
            $output
        );

        return $output->fetch();
    }
}
