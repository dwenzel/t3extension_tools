<?php

declare(strict_types=1);

namespace DWenzel\T3extensionTools\Tests\Unit\Service;

use DWenzel\T3extensionTools\Service\PluginConfigurationService;
use DWenzel\T3extensionTools\Service\PluginTypeResolver;
use DWenzel\T3extensionTools\Tests\Unit\Fixtures\Plugin\TypedPlugin;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Psr\Log\LoggerInterface;
use TYPO3\CMS\Core\Information\Typo3Version;

/**
 * $GLOBALS['TYPO3_CONF_VARS'], written by configurePlugins(), is restored
 * after each test (backupGlobals in UnitTests.xml).
 */
class PluginConfigurationServiceTest extends TestCase
{
    /**
     * @return array<string, array{string}>
     */
    public static function supportedPluginTypeDataProvider(): array
    {
        return [
            'empty type' => [''],
            'CType' => ['CType'],
        ];
    }

    #[Test]
    #[DataProvider('supportedPluginTypeDataProvider')]
    public function configurePluginsConfiguresPluginWithEmptyOrSupportedType(string $type): void
    {
        $logger = $this->createMock(LoggerInterface::class);
        $logger->expects($this->never())->method('error');
        $subject = new PluginConfigurationService([new TypedPlugin($type)], $logger, $this->createPluginTypeResolver());

        $subject->configurePlugins();

        self::assertSame(['Typed'], $this->getConfiguredPluginNames());
    }

    /**
     * @return array<string, array{string}>
     */
    public static function unsupportedPluginTypeDataProvider(): array
    {
        return [
            'list_type' => ['list_type'],
            'unknown type' => ['unknown'],
            'lower case ctype' => ['ctype'],
        ];
    }

    #[Test]
    #[DataProvider('unsupportedPluginTypeDataProvider')]
    public function configurePluginsSkipsPluginWithUnsupportedTypeAndLogsError(string $type): void
    {
        $logger = $this->createMock(LoggerInterface::class);
        $logger->expects($this->once())
            ->method('error')
            ->with(self::logicalAnd(
                self::stringContains(TypedPlugin::class),
                self::stringContains(sprintf('"%s"', $type)),
                self::stringContains('Allowed values: "CType"'),
            ));
        $subject = new PluginConfigurationService(
            [new TypedPlugin($type, 'Invalid'), new TypedPlugin('CType', 'Valid')],
            $logger,
            $this->createPluginTypeResolver()
        );

        $subject->configurePlugins();

        self::assertSame(['Valid'], $this->getConfiguredPluginNames());
    }

    #[Test]
    public function configurePluginsSkipsPluginWithUnsupportedTypeWithoutLogger(): void
    {
        $subject = new PluginConfigurationService(
            [new TypedPlugin('unknown', 'Invalid'), new TypedPlugin('', 'Valid')],
            null,
            $this->createPluginTypeResolver()
        );

        $subject->configurePlugins();

        self::assertSame(['Valid'], $this->getConfiguredPluginNames());
    }

    #[Test]
    public function configurePluginsConfiguresPluginWithEmptyTypeWithDefaultArguments(): void
    {
        $subject = new PluginConfigurationService([new TypedPlugin('')]);

        $subject->configurePlugins();

        self::assertSame(['Typed'], $this->getConfiguredPluginNames());
    }

    /**
     * Subclasses with their own constructor which do not call
     * parent::__construct() keep working.
     */
    #[Test]
    public function configurePluginsWorksInSubclassWithoutParentConstructorCall(): void
    {
        $subject = new class ([new TypedPlugin('unknown', 'Invalid'), new TypedPlugin('', 'Valid')]) extends PluginConfigurationService {
            /**
             * @param iterable<TypedPlugin> $plugins
             */
            public function __construct(iterable $plugins)
            {
                $this->plugins = $plugins;
            }
        };

        $subject->configurePlugins();

        self::assertSame(['Valid'], $this->getConfiguredPluginNames());
    }

    protected function createPluginTypeResolver(): PluginTypeResolver
    {
        $typo3Version = self::createStub(Typo3Version::class);
        $typo3Version->method('getMajorVersion')->willReturn(14);

        return new PluginTypeResolver($typo3Version);
    }

    /**
     * @return list<string>
     */
    protected function getConfiguredPluginNames(): array
    {
        return array_keys($GLOBALS['TYPO3_CONF_VARS']['EXTCONF']['extbase']['extensions']['TestPlugins']['plugins'] ?? []);
    }
}
