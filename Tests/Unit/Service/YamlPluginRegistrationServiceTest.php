<?php

declare(strict_types=1);

namespace DWenzel\T3extensionTools\Tests\Unit\Service;

use DWenzel\T3extensionTools\Configuration\PluginConfigurationInterface;
use DWenzel\T3extensionTools\Configuration\PluginRegistrationInterface;
use DWenzel\T3extensionTools\Service\PluginConfigurationParser;
use DWenzel\T3extensionTools\Service\PluginConfigurationScanner;
use DWenzel\T3extensionTools\Service\PluginRegistrar;
use DWenzel\T3extensionTools\Service\YamlPluginRegistrationService;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Psr\Log\LoggerInterface;

/**
 * $GLOBALS['TYPO3_CONF_VARS'], written by configurePlugins(), is restored
 * after each test (backupGlobals in UnitTests.xml). Each test creates its
 * own service, so no memoized state is shared between tests.
 */
class YamlPluginRegistrationServiceTest extends TestCase
{
    protected const EXTENSION_KEY = 'test_plugins';
    protected const FILE_NAME = 'YamlList.yaml';
    protected const FILE_PATH = '/path/to/test_plugins/Configuration/Plugins/YamlList.yaml';
    protected const YAML = <<<'YAML'
        plugin:
          extensionName: 'TestPlugins'
          name: 'YamlList'
          controllerActions:
            Vendor\TestPlugins\Controller\ListController: 'list,show'
        registration:
          title: 'YAML list plugin'
        YAML;

    #[Test]
    public function configurePluginsAndRegisterPluginsScanAndParseOnlyOnce(): void
    {
        $scanner = $this->createMock(PluginConfigurationScanner::class);
        $scanner->expects($this->once())
            ->method('findExtensionsWithPluginConfigurations')
            ->willReturn([self::EXTENSION_KEY => [self::FILE_NAME]]);
        $scanner->expects($this->once())
            ->method('getPluginConfigurationPath')
            ->with(self::EXTENSION_KEY, self::FILE_NAME)
            ->willReturn(self::FILE_PATH);
        $parser = $this->createMock(PluginConfigurationParser::class);
        $parser->expects($this->once())
            ->method('parseFile')
            ->with(self::FILE_PATH)
            ->willReturn($this->parsePlugin());
        $subject = new YamlPluginRegistrationService($scanner, $parser, null, self::createStub(PluginRegistrar::class));

        $subject->configurePlugins();
        $subject->registerPlugins();
    }

    #[Test]
    public function registerPluginsRegistersPluginsParsedForConfigurePlugins(): void
    {
        $parsedPlugins = [];
        $parser = self::createStub(PluginConfigurationParser::class);
        $parser->method('parseFile')->willReturnCallback(
            function () use (&$parsedPlugins): object {
                return $parsedPlugins[] = $this->parsePlugin();
            }
        );
        $registeredPlugins = [];
        $registrar = $this->createMock(PluginRegistrar::class);
        $registrar->expects($this->once())
            ->method('register')
            ->willReturnCallback(
                static function (PluginRegistrationInterface $plugin) use (&$registeredPlugins): string {
                    $registeredPlugins[] = $plugin;
                    return 'testplugins_yamllist';
                }
            );
        $subject = new YamlPluginRegistrationService(
            $this->createScannerStub([self::EXTENSION_KEY => [self::FILE_NAME]]),
            $parser,
            null,
            $registrar,
        );

        $subject->configurePlugins();
        $subject->registerPlugins();

        self::assertArrayHasKey(
            'YamlList',
            $GLOBALS['TYPO3_CONF_VARS']['EXTCONF']['extbase']['extensions']['TestPlugins']['plugins']
        );
        self::assertCount(1, $registeredPlugins);
        self::assertSame($parsedPlugins[0], $registeredPlugins[0]);
    }

    #[Test]
    public function repeatedCallsOfRegisterPluginsScanOnlyOnce(): void
    {
        $scanner = $this->createMock(PluginConfigurationScanner::class);
        $scanner->expects($this->once())
            ->method('findExtensionsWithPluginConfigurations')
            ->willReturn([]);
        $parser = $this->createMock(PluginConfigurationParser::class);
        $parser->expects($this->never())->method('parseFile');
        $registrar = $this->createMock(PluginRegistrar::class);
        $registrar->expects($this->never())->method('register');
        $subject = new YamlPluginRegistrationService($scanner, $parser, null, $registrar);

        $subject->registerPlugins();
        $subject->registerPlugins();
    }

    #[Test]
    public function fileThatCannotBeParsedIsNotParsedAgain(): void
    {
        $parser = $this->createMock(PluginConfigurationParser::class);
        $parser->expects($this->once())
            ->method('parseFile')
            ->willThrowException(new \RuntimeException('invalid', 1765000000));
        $registrar = $this->createMock(PluginRegistrar::class);
        $registrar->expects($this->never())->method('register');
        $subject = new YamlPluginRegistrationService(
            $this->createScannerStub([self::EXTENSION_KEY => [self::FILE_NAME]]),
            $parser,
            null,
            $registrar,
        );

        $subject->configurePlugins();
        $subject->registerPlugins();
    }

    #[Test]
    public function eachInstanceScansOnItsOwn(): void
    {
        $scanner = $this->createMock(PluginConfigurationScanner::class);
        $scanner->expects($this->exactly(2))
            ->method('findExtensionsWithPluginConfigurations')
            ->willReturn([]);
        $parser = self::createStub(PluginConfigurationParser::class);
        $registrar = self::createStub(PluginRegistrar::class);

        (new YamlPluginRegistrationService($scanner, $parser, null, $registrar))->registerPlugins();
        (new YamlPluginRegistrationService($scanner, $parser, null, $registrar))->registerPlugins();
    }

    /**
     * TYPO3 13 would not show the FlexForm of a "list_type" plugin. The
     * plugin is registered without it, the warning names the file.
     */
    #[Test]
    public function registerPluginsRegistersPluginAndLogsWarningNamingTheFileIfFlexFormIsIgnored(): void
    {
        $parser = self::createStub(PluginConfigurationParser::class);
        $parser->method('parseFile')->willReturnCallback(fn(): object => $this->parsePlugin());
        $registrar = $this->createMock(PluginRegistrar::class);
        $registrar->method('ignoresFlexForm')->willReturn(true);
        $registrar->expects($this->once())->method('register')->willReturn('testplugins_yamllist');
        $logger = $this->createMock(LoggerInterface::class);
        $logger->expects($this->never())->method('error');
        $logger->expects($this->once())
            ->method('warning')
            ->with(
                sprintf(
                    'FlexForm of plugin file %s is ignored. FlexForms need content element (CType) plugins, the plugin type is "list_type".',
                    self::FILE_PATH
                ),
                ['path' => self::FILE_PATH]
            );
        $subject = new YamlPluginRegistrationService(
            $this->createScannerStub([self::EXTENSION_KEY => [self::FILE_NAME]]),
            $parser,
            $logger,
            $registrar,
        );

        $subject->registerPlugins();
    }

    /**
     * Subclasses may return a list from findAndParsePluginConfigurations()
     */
    #[Test]
    public function registerPluginsNamesPluginTypeInWarningIfFilePathIsUnknown(): void
    {
        $plugin = $this->parsePlugin();
        $registrar = $this->createMock(PluginRegistrar::class);
        $registrar->method('ignoresFlexForm')->willReturn(true);
        $registrar->expects($this->once())->method('register')->willReturn('testplugins_yamllist');
        $logger = $this->createMock(LoggerInterface::class);
        $logger->expects($this->once())
            ->method('warning')
            ->with(
                sprintf(
                    'FlexForm of plugin %s is ignored. FlexForms need content element (CType) plugins, the plugin type is "list_type".',
                    get_debug_type($plugin)
                ),
                ['plugin' => get_debug_type($plugin)]
            );
        $subject = new readonly class (
            self::createStub(PluginConfigurationScanner::class),
            self::createStub(PluginConfigurationParser::class),
            $logger,
            $registrar,
            $plugin,
        ) extends YamlPluginRegistrationService {
            public function __construct(
                PluginConfigurationScanner $scanner,
                PluginConfigurationParser $parser,
                LoggerInterface $logger,
                PluginRegistrar $registrar,
                private object $plugin,
            ) {
                parent::__construct($scanner, $parser, $logger, $registrar);
            }

            protected function findAndParsePluginConfigurations(): array
            {
                return [$this->plugin];
            }
        };

        $subject->registerPlugins();
    }

    /**
     * Subclasses may return configurations without registration data from
     * findAndParsePluginConfigurations(). They are configured, not registered.
     */
    #[Test]
    public function registerPluginsSkipsConfigurationWithoutRegistrationData(): void
    {
        $registrar = $this->createMock(PluginRegistrar::class);
        $registrar->expects($this->never())->method('ignoresFlexForm');
        $registrar->expects($this->never())->method('register');
        $subject = new readonly class (
            self::createStub(PluginConfigurationScanner::class),
            self::createStub(PluginConfigurationParser::class),
            null,
            $registrar,
        ) extends YamlPluginRegistrationService {
            protected function findAndParsePluginConfigurations(): array
            {
                return [
                    new class implements PluginConfigurationInterface {
                        public function getPluginName(): string
                        {
                            return 'ConfigurationOnly';
                        }

                        public function getPluginType(): string
                        {
                            return 'CType';
                        }

                        public function getControllerActions(): array
                        {
                            return ['Vendor\\TestPlugins\\Controller\\ListController' => 'list'];
                        }

                        public function getNonCacheableControllerActions(): array
                        {
                            return [];
                        }

                        public function getExtensionName(): string
                        {
                            return 'TestPlugins';
                        }
                    },
                ];
            }
        };

        $subject->configurePlugins();
        $subject->registerPlugins();

        self::assertArrayHasKey(
            'ConfigurationOnly',
            $GLOBALS['TYPO3_CONF_VARS']['EXTCONF']['extbase']['extensions']['TestPlugins']['plugins']
        );
    }

    #[Test]
    public function registerPluginsLogsNoWarningIfFlexFormIsNotIgnored(): void
    {
        $parser = self::createStub(PluginConfigurationParser::class);
        $parser->method('parseFile')->willReturnCallback(fn(): object => $this->parsePlugin());
        $registrar = $this->createMock(PluginRegistrar::class);
        $registrar->method('ignoresFlexForm')->willReturn(false);
        $registrar->expects($this->once())->method('register')->willReturn('testplugins_yamllist');
        $logger = $this->createMock(LoggerInterface::class);
        $logger->expects($this->never())->method('warning');
        $subject = new YamlPluginRegistrationService(
            $this->createScannerStub([self::EXTENSION_KEY => [self::FILE_NAME]]),
            $parser,
            $logger,
            $registrar,
        );

        $subject->registerPlugins();
    }

    protected function parsePlugin(): object
    {
        return (new PluginConfigurationParser())->parseYaml(self::YAML);
    }

    /**
     * @param array<string, list<string>> $extensionsWithPlugins
     */
    protected function createScannerStub(array $extensionsWithPlugins): PluginConfigurationScanner
    {
        $scanner = self::createStub(PluginConfigurationScanner::class);
        $scanner->method('findExtensionsWithPluginConfigurations')->willReturn($extensionsWithPlugins);
        $scanner->method('getPluginConfigurationPath')->willReturn(self::FILE_PATH);

        return $scanner;
    }
}
