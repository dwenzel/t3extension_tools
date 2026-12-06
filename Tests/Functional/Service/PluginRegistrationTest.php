<?php

declare(strict_types=1);

namespace DWenzel\T3extensionTools\Tests\Functional\Service;

use DWenzel\T3extensionTools\TestPlugins\Controller\ListController;
use DWenzel\T3extensionTools\TestPlugins\Plugin\PhpInvalidTypePlugin;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Core\Core\Environment;
use TYPO3\CMS\Core\Information\Typo3Version;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

/**
 * Plugins of the fixture extension "test_plugins", defined by PHP classes
 * (PhpList, PhpEmptyType) and by a YAML file (YamlList), are configured and
 * registered. Invalid plugins are skipped without breaking the boot.
 */
class PluginRegistrationTest extends FunctionalTestCase
{
    protected const FLEX_FORM = 'FILE:EXT:test_plugins/Configuration/FlexForms/List.xml';

    protected array $coreExtensionsToLoad = ['install'];

    protected array $testExtensionsToLoad = [
        't3extension_tools',
        __DIR__ . '/../Fixtures/Extensions/test_plugins',
    ];

    protected bool $initializeDatabase = false;

    /**
     * @return array<string, array{string, string, string, string}>
     */
    public static function pluginDataProvider(): array
    {
        return [
            'PHP class' => ['PhpList', 'testplugins_phplist', 'PHP list plugin', 'Plugin defined by a PHP class'],
            'PHP class without type' => [
                'PhpEmptyType',
                'testplugins_phpemptytype',
                'PHP plugin without type',
                'Plugin defined by a PHP class without type',
            ],
            'YAML file' => ['YamlList', 'testplugins_yamllist', 'YAML list plugin', 'Plugin defined in YAML'],
        ];
    }

    #[Test]
    #[DataProvider('pluginDataProvider')]
    public function pluginIsConfiguredForExtbase(string $pluginName, string $signature, string $title, string $description): void
    {
        $plugin = $GLOBALS['TYPO3_CONF_VARS']['EXTCONF']['extbase']['extensions']['TestPlugins']['plugins'][$pluginName] ?? null;

        self::assertIsArray($plugin, 'plugin not configured');
        self::assertSame(['list', 'show'], $plugin['controllers'][ListController::class]['actions']);
        self::assertSame(['show'], $plugin['controllers'][ListController::class]['nonCacheableActions']);
    }

    #[Test]
    #[DataProvider('pluginDataProvider')]
    public function pluginIsRegisteredAsContentType(
        string $pluginName,
        string $signature,
        string $title,
        string $description,
    ): void {
        $item = $this->findContentTypeItem($signature);

        self::assertNotNull($item, 'no CType item ' . $signature);
        self::assertSame($title, $item['label']);
        self::assertSame($description, $item['description'] ?? '');
        self::assertSame('content-plugin', $item['icon']);
        self::assertSame('plugins', $item['group']);
    }

    #[Test]
    #[DataProvider('pluginDataProvider')]
    public function flexFormIsRegisteredForPluginSignature(string $pluginName, string $signature, string $title, string $description): void
    {
        self::assertSame(self::FLEX_FORM, $this->findFlexFormDataStructure($signature));
        self::assertStringContainsString(
            'pi_flexform',
            (string)($GLOBALS['TCA']['tt_content']['types'][$signature]['showitem'] ?? '')
        );
    }

    /**
     * MissingName.yaml (no plugin name), InvalidType.yaml (unsupported
     * MissingName.yaml (no plugin name), InvalidType.yaml (unsupported
     * plugin type), ZeroName.yaml and ZeroExtensionName.yaml (names TYPO3
     * treats as empty), ActionList.yaml (actions without controller class)
     * and the class PhpInvalidTypePlugin (unsupported plugin type) are
     * skipped without breaking the boot.
     */
    #[Test]
    public function invalidPluginsAreNotConfigured(): void
    {
        self::assertEqualsCanonicalizing(
            ['PhpList', 'PhpEmptyType', 'YamlList'],
            array_keys($GLOBALS['TYPO3_CONF_VARS']['EXTCONF']['extbase']['extensions']['TestPlugins']['plugins'])
        );
    }

    /**
     * @return array<string, array{string}>
     */
    public static function invalidPluginDataProvider(): array
    {
        return [
            'PHP class with invalid type' => ['testplugins_phpinvalidtype'],
            'YAML file with invalid type' => ['testplugins_invalidtype'],
        ];
    }

    #[Test]
    #[DataProvider('invalidPluginDataProvider')]
    public function invalidPluginIsNotRegistered(string $signature): void
    {
        self::assertNull($this->findContentTypeItem($signature));
        self::assertArrayNotHasKey($signature, $GLOBALS['TCA']['tt_content']['types']);
    }

    #[Test]
    public function errorIsLoggedForPhpPluginWithInvalidType(): void
    {
        $log = '';
        foreach (glob(Environment::getVarPath() . '/log/*.log') ?: [] as $file) {
            $log .= (string)file_get_contents($file);
        }

        self::assertStringContainsString(
            sprintf('Plugin is not configured. Plugin type "unknown" of %s is not supported.', PhpInvalidTypePlugin::class),
            $log
        );
        self::assertStringContainsString(
            sprintf('Plugin is not registered. Plugin type "unknown" of %s is not supported.', PhpInvalidTypePlugin::class),
            $log
        );
    }

    /**
     * TYPO3 13 stores the type given to configurePlugin(). TYPO3 14 has no
     * other type than CType.
     */
    #[Test]
    public function phpPluginWithoutTypeIsConfiguredAsContentElement(): void
    {
        if ((new Typo3Version())->getMajorVersion() >= 14) {
            self::assertNotNull($this->findContentTypeItem('testplugins_phpemptytype'));
            return;
        }

        self::assertSame(
            'CType',
            $GLOBALS['TYPO3_CONF_VARS']['EXTCONF']['extbase']['extensions']['TestPlugins']['plugins']['PhpEmptyType']['pluginType'] ?? null
        );
    }

    /**
     * @return array<string, mixed>|null
     */
    protected function findContentTypeItem(string $signature): ?array
    {
        foreach ($GLOBALS['TCA']['tt_content']['columns']['CType']['config']['items'] as $item) {
            if (($item['value'] ?? null) === $signature) {
                return $item;
            }
        }

        return null;
    }

    /**
     * TYPO3 14 keeps the data structure per record type, TYPO3 13 in the
     * "ds" array of the pi_flexform column, keyed by "<list_type>,<CType>".
     */
    protected function findFlexFormDataStructure(string $signature): ?string
    {
        if ((new Typo3Version())->getMajorVersion() >= 14) {
            return $GLOBALS['TCA']['tt_content']['types'][$signature]['columnsOverrides']['pi_flexform']['config']['ds'] ?? null;
        }

        return $GLOBALS['TCA']['tt_content']['columns']['pi_flexform']['config']['ds']['*,' . $signature] ?? null;
    }
}
