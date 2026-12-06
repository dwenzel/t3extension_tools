<?php

declare(strict_types=1);

namespace DWenzel\T3extensionTools\Tests\Unit\Service;

use DWenzel\T3extensionTools\Configuration\PluginConfigurationInterface;
use DWenzel\T3extensionTools\Configuration\PluginRegistrationInterface;
use DWenzel\T3extensionTools\Service\PluginConfigurationParser;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use TYPO3\CMS\Core\Information\Typo3Version;
use TYPO3\CMS\Extbase\Utility\ExtensionUtility;

class PluginConfigurationParserTest extends TestCase
{
    protected const FIXTURE_FILE = __DIR__ . '/../Fixtures/Packages/with_plugins/Configuration/Plugins/First.yaml';

    protected PluginConfigurationParser $subject;

    protected function setUp(): void
    {
        $this->subject = new PluginConfigurationParser();
    }

    /**
     * @return array<string, array{string, array<string, mixed>}>
     */
    public static function pluginDataProvider(): array
    {
        return [
            'complete plugin section' => [
                <<<YAML
                plugin:
                  extensionName: 'TestExtension'
                  name: 'TestPlugin'
                  type: 'CType'
                  controllerActions:
                    Test: 'list,show'
                  nonCacheableControllerActions:
                    Test: 'list'
                YAML,
                [
                    'getExtensionName' => 'TestExtension',
                    'getPluginName' => 'TestPlugin',
                    'getPluginType' => ExtensionUtility::PLUGIN_TYPE_CONTENT_ELEMENT,
                    'getControllerActions' => ['Test' => 'list,show'],
                    'getNonCacheableControllerActions' => ['Test' => 'list'],
                ],
            ],
            'type defaults to content element, actions to empty arrays' => [
                <<<YAML
                plugin:
                  extensionName: 'TestExtension'
                  name: 'TestPlugin'
                YAML,
                [
                    'getPluginType' => ExtensionUtility::PLUGIN_TYPE_CONTENT_ELEMENT,
                    'getControllerActions' => [],
                    'getNonCacheableControllerActions' => [],
                ],
            ],
            'actions as list' => [
                <<<YAML
                plugin:
                  extensionName: 'TestExtension'
                  name: 'TestPlugin'
                  controllerActions:
                    Test: ['list', 'show']
                YAML,
                ['getControllerActions' => ['Test' => ['list', 'show']]],
            ],
            'complete registration section' => [
                <<<YAML
                plugin:
                  extensionName: 'TestExtension'
                  name: 'TestPlugin'
                registration:
                  title: 'Test Plugin'
                  description: 'Test Description'
                  icon: 'test-icon'
                  group: 'test'
                  flexForm: 'FILE:EXT:test/flexform.xml'
                YAML,
                [
                    'getPluginTitle' => 'Test Plugin',
                    'getPluginDescription' => 'Test Description',
                    'getPluginIcon' => 'test-icon',
                    'getPluginGroup' => 'test',
                    'getFlexForm' => 'FILE:EXT:test/flexform.xml',
                ],
            ],
            'scalar registration values are converted to strings' => [
                <<<YAML
                plugin:
                  extensionName: 'TestExtension'
                  name: 'TestPlugin'
                registration:
                  title: 2024
                  description: 1.5
                  group: ~
                YAML,
                [
                    'getPluginTitle' => '2024',
                    'getPluginDescription' => '1.5',
                    'getPluginGroup' => '',
                ],
            ],
            'boolean registration values are converted to strings' => [
                <<<YAML
                plugin:
                  extensionName: 'TestExtension'
                  name: 'TestPlugin'
                registration:
                  title: true
                  description: false
                YAML,
                [
                    'getPluginTitle' => '1',
                    'getPluginDescription' => '',
                ],
            ],
            'extension name and plugin name are trimmed' => [
                <<<YAML
                plugin:
                  extensionName: ' TestExtension '
                  name: "\tTestPlugin "
                YAML,
                [
                    'getExtensionName' => 'TestExtension',
                    'getPluginName' => 'TestPlugin',
                ],
            ],
            'empty controller action maps' => [
                <<<YAML
                plugin:
                  extensionName: 'TestExtension'
                  name: 'TestPlugin'
                  controllerActions: {}
                  nonCacheableControllerActions: {}
                YAML,
                [
                    'getControllerActions' => [],
                    'getNonCacheableControllerActions' => [],
                ],
            ],
            'several controllers with string and list values' => [
                <<<YAML
                plugin:
                  extensionName: 'TestExtension'
                  name: 'TestPlugin'
                  controllerActions:
                    Vendor\Ext\Controller\FirstController: 'list,show'
                    Vendor\Ext\Controller\SecondController: ['list']
                  nonCacheableControllerActions:
                    Vendor\Ext\Controller\SecondController: ['list']
                YAML,
                [
                    'getControllerActions' => [
                        'Vendor\Ext\Controller\FirstController' => 'list,show',
                        'Vendor\Ext\Controller\SecondController' => ['list'],
                    ],
                    'getNonCacheableControllerActions' => [
                        'Vendor\Ext\Controller\SecondController' => ['list'],
                    ],
                ],
            ],
            'registration values default to empty strings' => [
                <<<YAML
                plugin:
                  extensionName: 'TestExtension'
                  name: 'TestPlugin'
                YAML,
                [
                    'getPluginTitle' => '',
                    'getPluginDescription' => '',
                    'getPluginIcon' => '',
                    'getPluginGroup' => '',
                    'getFlexForm' => '',
                ],
            ],
        ];
    }

    /**
     * @param array<string, mixed> $expectedValues getter => expected value
     */
    #[Test]
    #[DataProvider('pluginDataProvider')]
    public function parseYamlReturnsConfigurationWithExpectedValues(string $yaml, array $expectedValues): void
    {
        $result = $this->subject->parseYaml($yaml);

        self::assertInstanceOf(PluginConfigurationInterface::class, $result);
        self::assertInstanceOf(PluginRegistrationInterface::class, $result);
        foreach ($expectedValues as $getter => $expected) {
            self::assertSame($expected, $result->$getter(), $getter);
        }
    }

    /**
     * @return array<string, array{string}>
     */
    public static function invalidYamlDataProvider(): array
    {
        return [
            'empty content' => [''],
            'missing plugin section' => ["registration:\n  title: 'Test Plugin'"],
            'invalid syntax' => ["plugin:\n  name: 'a\n - b"],
            'plugin section is not a map' => ["plugin: 'TestPlugin'"],
            'missing extension name' => ["plugin:\n  name: 'TestPlugin'"],
            'empty extension name' => ["plugin:\n  extensionName: ''\n  name: 'TestPlugin'"],
            'missing plugin name' => ["plugin:\n  extensionName: 'TestExtension'"],
            'plugin name is not a string' => ["plugin:\n  extensionName: 'TestExtension'\n  name: ['a']"],
            'plugin type is not a string' => ["plugin:\n  extensionName: 'TestExtension'\n  name: 'TestPlugin'\n  type: ['CType']"],
            'controller actions are not a map' => ["plugin:\n  extensionName: 'TestExtension'\n  name: 'TestPlugin'\n  controllerActions: 'list'"],
            'registration section is not a map' => ["plugin:\n  extensionName: 'TestExtension'\n  name: 'TestPlugin'\nregistration: 'x'"],
        ];
    }

    #[Test]
    #[DataProvider('invalidYamlDataProvider')]
    public function parseYamlThrowsExceptionForInvalidContent(string $yaml): void
    {
        $this->expectException(\RuntimeException::class);

        $this->subject->parseYaml($yaml);
    }

    /**
     * @return array<string, array{string}>
     */
    public static function invalidRegistrationValueDataProvider(): array
    {
        return [
            'registration title is not a string' => ["plugin:\n  extensionName: 'TestExtension'\n  name: 'TestPlugin'\nregistration:\n  title: ['a']"],
            'registration flexForm is not a string' => ["plugin:\n  extensionName: 'TestExtension'\n  name: 'TestPlugin'\nregistration:\n  flexForm:\n    a: 'b'"],
        ];
    }

    #[Test]
    #[DataProvider('invalidRegistrationValueDataProvider')]
    public function parseYamlThrowsExceptionForNonScalarRegistrationValue(string $yaml): void
    {
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionCode(1765032001);

        $this->subject->parseYaml($yaml);
    }

    /**
     * @return array<string, array{string, int, string}>
     */
    public static function invalidNameDataProvider(): array
    {
        return [
            'extension name "0"' => ["extensionName: '0'\n  name: 'TestPlugin'", 1796573861, '"plugin.extensionName" must not be "0"'],
            'extension name "0" with spaces' => ["extensionName: ' 0 '\n  name: 'TestPlugin'", 1796573861, '"plugin.extensionName" must not be "0"'],
            'plugin name "0"' => ["extensionName: 'TestExtension'\n  name: '0'", 1796573861, '"plugin.name" must not be "0"'],
            'whitespace plugin name' => ["extensionName: 'TestExtension'\n  name: ' '", 1763200002, '"plugin.name" must be a non-empty string'],
        ];
    }

    #[Test]
    #[DataProvider('invalidNameDataProvider')]
    public function parseYamlThrowsExceptionForInvalidName(string $names, int $code, string $message): void
    {
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionCode($code);
        $this->expectExceptionMessage($message);

        $this->subject->parseYaml("plugin:\n  " . $names);
    }

    /**
     * @return array<string, array{string, int, string}>
     */
    public static function invalidControllerActionsDataProvider(): array
    {
        return [
            'plain list' => ["controllerActions: ['list']", 1796573862, '"plugin.controllerActions" must have controller class names as keys, found "0"'],
            'plain list of non-cacheable actions' => ["nonCacheableControllerActions: ['list', 'show']", 1796573862, '"plugin.nonCacheableControllerActions" must have controller class names as keys, found "0"'],
            'integer key' => ["controllerActions:\n    123: 'list'", 1796573862, 'found "123"'],
            'empty key' => ["controllerActions:\n    '': 'list'", 1796573862, 'found ""'],
            'whitespace key' => ["controllerActions:\n    ' ': 'list'", 1796573862, 'found " "'],
            'nested list' => ["controllerActions:\n    Test: [['list']]", 1796573863, '"plugin.controllerActions.Test" must be a string or a list of strings, found a nested list or map'],
            'map in list' => ["controllerActions:\n    Test:\n      - 'list'\n      - a: 'show'", 1796573863, '"plugin.controllerActions.Test"'],
            'nested non-cacheable actions' => ["nonCacheableControllerActions:\n    Test: [['list']]", 1796573863, '"plugin.nonCacheableControllerActions.Test"'],
        ];
    }

    #[Test]
    #[DataProvider('invalidControllerActionsDataProvider')]
    public function parseYamlThrowsExceptionForInvalidControllerActions(string $actions, int $code, string $message): void
    {
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionCode($code);
        $this->expectExceptionMessage($message);

        $this->subject->parseYaml("plugin:\n  extensionName: 'TestExtension'\n  name: 'TestPlugin'\n  " . $actions);
    }

    /**
     * TYPO3 casts scalar values to string, splits them at commas and keeps
     * lists as they are. Empty actions have no effect and are accepted.
     *
     * @return array<string, array{string, mixed}>
     */
    public static function acceptedActionValueDataProvider(): array
    {
        return [
            'empty string' => ["''", ''],
            'whitespace string' => ["' '", ' '],
            'string with trailing comma' => ["'list,'", 'list,'],
            'integer' => ['1', 1],
            'boolean' => ['true', true],
            'null' => ['~', null],
            'empty list' => ['[]', []],
            'list with empty string' => ["['list', '']", ['list', '']],
            'list with integer' => ["['list', 1]", ['list', 1]],
            'list with null' => ["['list', ~]", ['list', null]],
            'map of strings' => ['{a: list}', ['a' => 'list']],
        ];
    }

    #[Test]
    #[DataProvider('acceptedActionValueDataProvider')]
    public function parseYamlAcceptsActionValuesThatTypo3Accepts(string $value, mixed $expected): void
    {
        $result = $this->subject->parseYaml(sprintf(
            "plugin:\n  extensionName: 'TestExtension'\n  name: 'TestPlugin'\n  controllerActions:\n    Test: %1\$s\n  nonCacheableControllerActions:\n    Test: %1\$s",
            $value
        ));

        self::assertInstanceOf(PluginConfigurationInterface::class, $result);
        self::assertSame(['Test' => $expected], $result->getControllerActions());
        self::assertSame(['Test' => $expected], $result->getNonCacheableControllerActions());
    }

    /**
     * @return array<string, array{string, int, string}>
     */
    public static function invalidFileContentDataProvider(): array
    {
        return [
            'plugin name "0"' => ["plugin:\n  extensionName: 'TestExtension'\n  name: '0'", 1796573861, '"plugin.name" must not be "0" in %s'],
            'plain list of actions' => ["plugin:\n  extensionName: 'TestExtension'\n  name: 'TestPlugin'\n  controllerActions: ['list']", 1796573862, 'found "0" in %s'],
            'nested actions' => ["plugin:\n  extensionName: 'TestExtension'\n  name: 'TestPlugin'\n  controllerActions:\n    Test: [['list']]", 1796573863, '"plugin.controllerActions.Test" must be a string or a list of strings, found a nested list or map in %s'],
        ];
    }

    #[Test]
    #[DataProvider('invalidFileContentDataProvider')]
    public function parseFileThrowsExceptionNamingTheFileForInvalidContent(string $yaml, int $code, string $message): void
    {
        $filePath = tempnam(sys_get_temp_dir(), 'plugin');
        self::assertIsString($filePath);
        file_put_contents($filePath, $yaml);
        try {
            $this->expectException(\RuntimeException::class);
            $this->expectExceptionCode($code);
            $this->expectExceptionMessage(sprintf($message, $filePath));

            $this->subject->parseFile($filePath);
        } finally {
            unlink($filePath);
        }
    }

    #[Test]
    public function parseFileReturnsConfigurationFromFile(): void
    {
        $result = $this->subject->parseFile(self::FIXTURE_FILE);

        self::assertInstanceOf(PluginConfigurationInterface::class, $result);
        self::assertSame('First', $result->getPluginName());
    }

    #[Test]
    public function parseFileThrowsExceptionForMissingFile(): void
    {
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionCode(8656676970);

        $this->subject->parseFile(__DIR__ . '/does-not-exist.yaml');
    }

    #[Test]
    public function parseFileThrowsExceptionForUnreadableFile(): void
    {
        $filePath = tempnam(sys_get_temp_dir(), 'plugin');
        self::assertIsString($filePath);
        chmod($filePath, 0000);
        try {
            if (is_readable($filePath)) {
                self::markTestSkipped('The file is readable regardless of its permissions (e.g. when running as root).');
            }
            $this->expectException(\RuntimeException::class);
            $this->expectExceptionCode(1765032002);

            $this->subject->parseFile($filePath);
        } finally {
            chmod($filePath, 0600);
            unlink($filePath);
        }
    }

    /**
     * @return array<string, array{int, string}>
     */
    public static function validPluginTypeDataProvider(): array
    {
        return [
            'CType on TYPO3 13' => [13, 'CType'],
            'CType on TYPO3 14' => [14, 'CType'],
            'list_type on TYPO3 13' => [13, 'list_type'],
        ];
    }

    #[Test]
    #[DataProvider('validPluginTypeDataProvider')]
    public function parseYamlAcceptsValidPluginType(int $majorVersion, string $type): void
    {
        $subject = new PluginConfigurationParser($this->createTypo3VersionStub($majorVersion));

        $result = $subject->parseYaml($this->createYamlWithPluginType($type));

        self::assertInstanceOf(PluginConfigurationInterface::class, $result);
        self::assertSame($type, $result->getPluginType());
    }

    /**
     * @return array<string, array{int, string, string}>
     */
    public static function invalidPluginTypeDataProvider(): array
    {
        return [
            'list_type on TYPO3 14' => [14, 'list_type', '"CType"'],
            'unknown type on TYPO3 13' => [13, 'unknown', '"CType", "list_type"'],
            'unknown type on TYPO3 14' => [14, 'unknown', '"CType"'],
            'empty type on TYPO3 13' => [13, '', '"CType", "list_type"'],
            'empty type on TYPO3 14' => [14, '', '"CType"'],
            'lower case ctype on TYPO3 14' => [14, 'ctype', '"CType"'],
            'list on TYPO3 13' => [13, 'list', '"CType", "list_type"'],
        ];
    }

    #[Test]
    #[DataProvider('invalidPluginTypeDataProvider')]
    public function parseYamlThrowsExceptionForInvalidPluginType(int $majorVersion, string $type, string $allowedValues): void
    {
        $subject = new PluginConfigurationParser($this->createTypo3VersionStub($majorVersion));

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionCode(1796515201);
        $this->expectExceptionMessage(sprintf('"plugin.type" "%s" is not supported', $type));
        $this->expectExceptionMessage('Allowed values: ' . $allowedValues);

        $subject->parseYaml($this->createYamlWithPluginType($type));
    }

    #[Test]
    public function parseFileThrowsExceptionNamingTheFileForInvalidPluginType(): void
    {
        $subject = new PluginConfigurationParser($this->createTypo3VersionStub(14));
        $filePath = tempnam(sys_get_temp_dir(), 'plugin');
        self::assertIsString($filePath);
        file_put_contents($filePath, $this->createYamlWithPluginType('list_type'));
        try {
            $this->expectException(\RuntimeException::class);
            $this->expectExceptionCode(1796515201);
            $this->expectExceptionMessage(sprintf('"plugin.type" "list_type" is not supported in %s', $filePath));

            $subject->parseFile($filePath);
        } finally {
            unlink($filePath);
        }
    }

    #[Test]
    public function parseFileUsesParseYamlOfSubclass(): void
    {
        $subject = new class extends PluginConfigurationParser {
            public function parseYaml(string $yamlContent): object
            {
                $result = parent::parseYaml($yamlContent);
                assert($result instanceof PluginConfigurationInterface);

                return new \ArrayObject(['pluginName' => $result->getPluginName()]);
            }
        };

        $result = $subject->parseFile(self::FIXTURE_FILE);

        self::assertInstanceOf(\ArrayObject::class, $result);
        self::assertSame('First', $result['pluginName']);
    }

    #[Test]
    public function subclassWithoutParentConstructorCallValidatesPluginType(): void
    {
        $subject = new class extends PluginConfigurationParser {
            public function __construct() {}
        };

        $result = $subject->parseYaml($this->createYamlWithPluginType('CType'));

        self::assertInstanceOf(PluginConfigurationInterface::class, $result);
        self::assertSame('CType', $result->getPluginType());

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionCode(1796515201);

        $subject->parseYaml($this->createYamlWithPluginType('unknown'));
    }

    protected function createTypo3VersionStub(int $majorVersion): Typo3Version
    {
        $typo3Version = self::createStub(Typo3Version::class);
        $typo3Version->method('getMajorVersion')->willReturn($majorVersion);

        return $typo3Version;
    }

    protected function createYamlWithPluginType(string $type): string
    {
        return sprintf("plugin:\n  extensionName: 'TestExtension'\n  name: 'TestPlugin'\n  type: '%s'", $type);
    }
}
