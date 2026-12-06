<?php

declare(strict_types=1);

namespace DWenzel\T3extensionTools\Tests\Unit\Service;

use DWenzel\T3extensionTools\Configuration\PluginRegistrationInterface;
use DWenzel\T3extensionTools\Service\PluginRegistrar;
use DWenzel\T3extensionTools\Service\PluginRegistrationService;
use DWenzel\T3extensionTools\Service\PluginTypeResolver;
use DWenzel\T3extensionTools\Tests\Unit\Fixtures\Plugin\TypedPlugin;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Psr\Log\LoggerInterface;
use TYPO3\CMS\Core\Information\Typo3Version;

class PluginRegistrationServiceTest extends TestCase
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
    public function registerPluginsRegistersPluginWithEmptyOrSupportedType(string $type): void
    {
        $plugin = new TypedPlugin($type);
        $registrar = $this->createMock(PluginRegistrar::class);
        $registrar->expects($this->once())
            ->method('register')
            ->with(self::identicalTo($plugin))
            ->willReturn('testplugins_typed');
        $logger = $this->createMock(LoggerInterface::class);
        $logger->expects($this->never())->method('error');
        $subject = new PluginRegistrationService([$plugin], $registrar, $logger, $this->createPluginTypeResolver());

        $subject->registerPlugins();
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

    /**
     * A plugin that is not configured (see PluginConfigurationService)
     * must not be registered either.
     */
    #[Test]
    #[DataProvider('unsupportedPluginTypeDataProvider')]
    public function registerPluginsSkipsPluginWithUnsupportedTypeAndLogsError(string $type): void
    {
        $registered = [];
        $registrar = $this->createMock(PluginRegistrar::class);
        $registrar->expects($this->once())
            ->method('register')
            ->willReturnCallback(static function (PluginRegistrationInterface $plugin) use (&$registered): string {
                $registered[] = $plugin->getPluginName();
                return 'testplugins_' . strtolower($plugin->getPluginName());
            });
        $logger = $this->createMock(LoggerInterface::class);
        $logger->expects($this->once())
            ->method('error')
            ->with(self::logicalAnd(
                self::stringContains(TypedPlugin::class),
                self::stringContains(sprintf('"%s"', $type)),
                self::stringContains('Allowed values: "CType"'),
            ));
        $subject = new PluginRegistrationService(
            [new TypedPlugin($type, 'Invalid'), new TypedPlugin('CType', 'Valid')],
            $registrar,
            $logger,
            $this->createPluginTypeResolver()
        );

        $subject->registerPlugins();

        self::assertSame(['Valid'], $registered);
    }

    #[Test]
    public function registerPluginsSkipsPluginWithUnsupportedTypeWithoutLogger(): void
    {
        $registrar = $this->createMock(PluginRegistrar::class);
        $registrar->expects($this->never())->method('register');
        $subject = new PluginRegistrationService(
            [new TypedPlugin('unknown')],
            $registrar,
            null,
            $this->createPluginTypeResolver()
        );

        $subject->registerPlugins();
    }

    /**
     * Subclasses with their own constructor which do not call
     * parent::__construct() keep working.
     */
    #[Test]
    public function registerPluginsWorksInSubclassWithoutParentConstructorCall(): void
    {
        $plugin = new TypedPlugin('', 'Valid');
        $registrar = $this->createMock(PluginRegistrar::class);
        $registrar->expects($this->once())
            ->method('register')
            ->with(self::identicalTo($plugin))
            ->willReturn('testplugins_valid');
        $subject = new class ([new TypedPlugin('unknown', 'Invalid'), $plugin], $registrar) extends PluginRegistrationService {
            /**
             * @param iterable<TypedPlugin> $plugins
             */
            public function __construct(iterable $plugins, PluginRegistrar $registrar)
            {
                $this->plugins = $plugins;
                $this->registrar = $registrar;
            }
        };

        $subject->registerPlugins();
    }

    /**
     * TYPO3 13 would not show the FlexForm of a "list_type" plugin. The
     * plugin is registered without it.
     */
    #[Test]
    public function registerPluginsRegistersListTypePluginAndLogsWarningIfFlexFormIsIgnored(): void
    {
        $plugin = new TypedPlugin('list_type', 'Typed', 'FILE:EXT:test_plugins/Configuration/FlexForms/List.xml');
        $registrar = $this->createMock(PluginRegistrar::class);
        $registrar->expects($this->once())->method('ignoresFlexForm')->with(self::identicalTo($plugin))->willReturn(true);
        $registrar->expects($this->once())
            ->method('register')
            ->with(self::identicalTo($plugin))
            ->willReturn('testplugins_typed');
        $logger = $this->createMock(LoggerInterface::class);
        $logger->expects($this->never())->method('error');
        $logger->expects($this->once())
            ->method('warning')
            ->with(
                sprintf(
                    'FlexForm of plugin %s is ignored. FlexForms need content element (CType) plugins, the plugin type is "list_type".',
                    TypedPlugin::class
                ),
                ['plugin' => TypedPlugin::class]
            );
        $subject = new PluginRegistrationService([$plugin], $registrar, $logger, $this->createPluginTypeResolver(13));

        $subject->registerPlugins();
    }

    #[Test]
    public function registerPluginsLogsNoWarningIfFlexFormIsNotIgnored(): void
    {
        $registrar = $this->createMock(PluginRegistrar::class);
        $registrar->method('ignoresFlexForm')->willReturn(false);
        $registrar->expects($this->once())->method('register')->willReturn('testplugins_typed');
        $logger = $this->createMock(LoggerInterface::class);
        $logger->expects($this->never())->method('warning');
        $subject = new PluginRegistrationService(
            [new TypedPlugin('CType', 'Typed', 'FILE:EXT:test_plugins/Configuration/FlexForms/List.xml')],
            $registrar,
            $logger,
            $this->createPluginTypeResolver()
        );

        $subject->registerPlugins();
    }

    protected function createPluginTypeResolver(int $majorVersion = 14): PluginTypeResolver
    {
        $typo3Version = self::createStub(Typo3Version::class);
        $typo3Version->method('getMajorVersion')->willReturn($majorVersion);

        return new PluginTypeResolver($typo3Version);
    }
}
