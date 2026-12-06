<?php

declare(strict_types=1);

namespace DWenzel\T3extensionTools\Tests\Unit\Service;

use DWenzel\T3extensionTools\Configuration\PluginRegistrationInterface;
use DWenzel\T3extensionTools\Service\PluginConfigurationParser;
use DWenzel\T3extensionTools\Service\PluginConfigurationScanner;
use DWenzel\T3extensionTools\Service\PluginRegistrar;
use DWenzel\T3extensionTools\Service\YamlPluginRegistrationService;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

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
