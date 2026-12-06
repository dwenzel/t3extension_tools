<?php

declare(strict_types=1);

namespace DWenzel\T3extensionTools\Tests\Unit\Compatibility;

use DWenzel\T3extensionTools\Tests\Unit\Fixtures\NonStrict\IntConstantArgument;
use DWenzel\T3extensionTools\Tests\Unit\Fixtures\NonStrict\IntConstantCommand;
use DWenzel\T3extensionTools\Tests\Unit\Fixtures\NonStrict\IntConstantDescribableWizard;
use DWenzel\T3extensionTools\Tests\Unit\Fixtures\NonStrict\IntConstantOption;
use DWenzel\T3extensionTools\Tests\Unit\Fixtures\NonStrict\IntConstantUpgradeWizard;
use DWenzel\T3extensionTools\Tests\Unit\Fixtures\NonStrict\IntPropertyPlugin;
use DWenzel\T3extensionTools\Tests\Unit\Fixtures\NonStrict\IntTableConnectionUser;
use DWenzel\T3extensionTools\Traits\Upgrade\UpgradeWizardTrait;
use DWenzel\T3extensionTools\Update\DescribableTrait;
use PHPUnit\Framework\Attributes\IgnoreDeprecations;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use TYPO3\CMS\Core\Database\Connection;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Utility\GeneralUtility;

/**
 * The traits declare strict types. Constants and properties of consuming
 * classes with other scalar types are converted as before.
 */
class NonStrictConsumerTest extends TestCase
{
    #[Test]
    public function argumentPropertiesAreConverted(): void
    {
        self::assertSame('2024', IntConstantArgument::name());
        self::assertSame(2, IntConstantArgument::mode());
        self::assertSame('42', IntConstantArgument::description());
        self::assertSame('7', IntConstantArgument::defaultValue());
    }

    #[Test]
    public function optionPropertiesAreConverted(): void
    {
        self::assertSame('2024', IntConstantOption::name());
        self::assertSame(4, IntConstantOption::mode());
        self::assertSame('42', IntConstantOption::description());
        self::assertSame('1', IntConstantOption::shortCut());
        self::assertNull(IntConstantOption::defaultValue());
    }

    #[Test]
    public function pluginPropertiesAreConverted(): void
    {
        $plugin = new IntPropertyPlugin();

        self::assertSame('1', $plugin->getExtensionName());
        self::assertSame('2', $plugin->getPluginName());
        self::assertSame('3', $plugin->getPluginType());
        self::assertSame('4', $plugin->getPluginTitle());
        self::assertSame('5', $plugin->getPluginDescription());
        self::assertSame('6', $plugin->getPluginIcon());
        self::assertSame('7', $plugin->getPluginGroup());
        self::assertSame('8', $plugin->getFlexForm());
    }

    #[Test]
    public function upgradeWizardTitleDescriptionAndPrerequisitesAreConverted(): void
    {
        $wizard = new IntConstantUpgradeWizard();

        self::assertSame('1', $wizard->getTitle());
        self::assertSame('3', $wizard->getDescription());
        self::assertSame([], $wizard->getPrerequisites());
    }

    #[Test]
    #[IgnoreDeprecations('is deprecated since t3extension_tools')]
    public function deprecatedDescribableTraitIsConvertedAndTriggersDeprecation(): void
    {
        $this->expectUserDeprecationMessage(
            DescribableTrait::class . ' (used by ' . IntConstantDescribableWizard::class . ')'
            . ' is deprecated since t3extension_tools 7.1 and will be removed in 8.0.'
            . ' Use ' . UpgradeWizardTrait::class . ' and the #[UpgradeWizard] attribute instead.'
        );
        $wizard = new IntConstantDescribableWizard();

        self::assertSame('1', $wizard->getTitle());
        self::assertSame('2', $wizard->getIdentifier());
        self::assertSame('3', $wizard->getDescription());
    }

    #[Test]
    public function databaseTableIsConverted(): void
    {
        $connection = self::createStub(Connection::class);
        $connectionPool = $this->createMock(ConnectionPool::class);
        $connectionPool->expects($this->once())
            ->method('getConnectionForTable')
            ->with('1')
            ->willReturn($connection);
        GeneralUtility::addInstance(ConnectionPool::class, $connectionPool);

        try {
            self::assertSame($connection, (new IntTableConnectionUser())->connection());
        } finally {
            GeneralUtility::purgeInstances();
        }
    }

    #[Test]
    public function commandMessagesAndSqlFilePathAreConverted(): void
    {
        $command = new IntConstantCommand('test');

        self::assertSame('1', $command->getDescription());
        self::assertSame('2', $command->getHelp());
        self::assertSame('3', $command->sqlFilePath());
    }
}
