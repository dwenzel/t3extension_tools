<?php

declare(strict_types=1);

namespace DWenzel\T3extensionTools\Tests\Unit\Configuration;

use DWenzel\T3extensionTools\Configuration\ExtensionConfiguration;
use DWenzel\T3extensionTools\Configuration\InvalidConfigurationException;
use PHPUnit\Framework\Attributes\IgnoreDeprecations;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use TYPO3\CMS\Core\Imaging\IconProvider\BitmapIconProvider;
use TYPO3\CMS\Core\Imaging\IconProvider\SvgIconProvider;
use TYPO3\CMS\Core\Imaging\IconRegistry;
use TYPO3\CMS\Core\Utility\GeneralUtility;

class InvalidIconProviderClass {}

class ExtensionConfigurationTest extends TestCase
{
    protected function tearDown(): void
    {
        GeneralUtility::purgeInstances();
        parent::tearDown();
    }

    #[Test] public function registerIconsWithInvalidProviderThrowsException(): void
    {
        $this->expectException(InvalidConfigurationException::class);

        // Create a test class extending ExtensionConfiguration
        $testClass = new class extends ExtensionConfiguration {
            public static function testRegisterWithInvalidProvider(): void
            {
                self::registerIconsWithProvider(['test' => 'path/to/icon.png'], InvalidIconProviderClass::class);
            }
        };

        $testClass::testRegisterWithInvalidProvider();
    }

    #[Test] public function registerIconsWithEmptyArrayDoesNotRegisterIcons(): void
    {
        // Create a mock for IconRegistry
        $iconRegistryMock = $this->createMock(IconRegistry::class);
        $iconRegistryMock->expects($this->never())
            ->method('registerIcon');
        GeneralUtility::setSingletonInstance(IconRegistry::class, $iconRegistryMock);

        // Create a test class extending ExtensionConfiguration
        $testClass = new class extends ExtensionConfiguration {
            public static function testRegisterWithEmptyArray(): void
            {
                self::registerIconsWithProvider([], SvgIconProvider::class);
            }
        };

        $testClass::testRegisterWithEmptyArray();
    }

    #[Test] #[IgnoreDeprecations('is deprecated since t3extension_tools')] public function registerIconsRegistersEachIconWithItsProvider(): void
    {
        $registered = [];
        $iconRegistryMock = $this->createMock(IconRegistry::class);
        $iconRegistryMock->expects($this->exactly(2))
            ->method('registerIcon')
            ->willReturnCallback(
                static function (string $identifier, string $provider, array $options) use (&$registered): void {
                    $registered[] = [$identifier, $provider, $options];
                }
            );
        GeneralUtility::setSingletonInstance(IconRegistry::class, $iconRegistryMock);
        $this->expectUserDeprecationMessageMatches('/registerIcons\(\) is deprecated/');

        $testClass = new class extends ExtensionConfiguration {
            protected const BITMAP_ICONS_TO_REGISTER = ['bitmap-icon' => 'path/to/icon.png'];
            protected const SVG_ICONS_TO_REGISTER = ['svg-icon' => 'path/to/icon.svg'];
        };

        $testClass::registerIcons();

        self::assertSame(
            [
                ['bitmap-icon', BitmapIconProvider::class, ['source' => 'path/to/icon.png']],
                ['svg-icon', SvgIconProvider::class, ['source' => 'path/to/icon.svg']],
            ],
            $registered
        );
    }

    #[Test] #[IgnoreDeprecations('is deprecated since t3extension_tools')] public function registerIconsTriggersDeprecation(): void
    {
        $this->expectUserDeprecationMessage(
            'DWenzel\\T3extensionTools\\Configuration\\ExtensionConfiguration::registerIcons() is deprecated'
            . ' since t3extension_tools 6.2 and will be removed in 8.0. Register icons in Configuration/Icons.php instead.'
        );

        $testClass = new class extends ExtensionConfiguration {};

        $testClass::registerIcons();
    }

    /**
     * $GLOBALS['TCA'] is restored after each test (backupGlobals in UnitTests.xml).
     */
    #[Test] public function registerPageTSConfigFilesAddsEachFileToThePageTsConfigIncludes(): void
    {
        $GLOBALS['TCA']['pages']['columns'] = [];
        $testClass = new class extends ExtensionConfiguration {
            public const EXTENSION_KEY = 'test_extension';
            protected const REGISTER_PAGE_TSCONFIG_FILES = [
                'Configuration/TsConfig/Page/Default.tsconfig' => 'Default',
                'Configuration/TsConfig/Page/Extra.tsconfig' => 'Extra',
            ];
        };

        $testClass::registerPageTSConfigFiles();

        self::assertSame(
            [
                ['label' => 'Default (test_extension)', 'value' => 'EXT:test_extension/Configuration/TsConfig/Page/Default.tsconfig'],
                ['label' => 'Extra (test_extension)', 'value' => 'EXT:test_extension/Configuration/TsConfig/Page/Extra.tsconfig'],
            ],
            $GLOBALS['TCA']['pages']['columns']['tsconfig_includes']['config']['items']
        );
    }

    #[Test] public function registerPageTSConfigFilesWithoutFilesDoesNotChangeTca(): void
    {
        $GLOBALS['TCA']['pages']['columns'] = [];
        $testClass = new class extends ExtensionConfiguration {};

        $testClass::registerPageTSConfigFiles();

        self::assertSame([], $GLOBALS['TCA']['pages']['columns']);
    }
}
