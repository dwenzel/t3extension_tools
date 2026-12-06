<?php

declare(strict_types=1);

namespace DWenzel\T3extensionTools\Tests\Unit\Service;

use DWenzel\T3extensionTools\Service\PluginRegistrar;
use DWenzel\T3extensionTools\Tests\Unit\Fixtures\Plugin\TypedPlugin;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use TYPO3\CMS\Core\Information\Typo3Version;

class PluginRegistrarTest extends TestCase
{
    protected const FLEX_FORM = 'FILE:EXT:test_plugins/Configuration/FlexForms/List.xml';

    /**
     * @return array<string, array{int, string, string, bool}>
     */
    public static function ignoresFlexFormDataProvider(): array
    {
        return [
            'list_type with FlexForm on TYPO3 13' => [13, 'list_type', self::FLEX_FORM, true],
            'list_type without FlexForm on TYPO3 13' => [13, 'list_type', '', false],
            'CType with FlexForm on TYPO3 13' => [13, 'CType', self::FLEX_FORM, false],
            'empty type with FlexForm on TYPO3 13' => [13, '', self::FLEX_FORM, false],
            'CType with FlexForm on TYPO3 14' => [14, 'CType', self::FLEX_FORM, false],
            'list_type with FlexForm on TYPO3 14' => [14, 'list_type', self::FLEX_FORM, false],
        ];
    }

    /**
     * TYPO3 13 would not show the FlexForm of a "list_type" plugin. In
     * TYPO3 14 the FlexForm is passed to registerPlugin(), a "list_type"
     * plugin is rejected before.
     */
    #[Test]
    #[DataProvider('ignoresFlexFormDataProvider')]
    public function ignoresFlexFormReturnsTrueOnlyForListTypePluginWithFlexFormOnTypo3V13(
        int $majorVersion,
        string $type,
        string $flexForm,
        bool $expected,
    ): void {
        $subject = new PluginRegistrar($this->createTypo3VersionStub($majorVersion));

        self::assertSame($expected, $subject->ignoresFlexForm(new TypedPlugin($type, 'Typed', $flexForm)));
    }

    #[Test]
    public function ignoresFlexFormUsesInstalledTypo3VersionByDefault(): void
    {
        $plugin = new TypedPlugin('list_type', 'Typed', self::FLEX_FORM);
        $expected = (new PluginRegistrar(new Typo3Version()))->ignoresFlexForm($plugin);

        self::assertSame($expected, (new PluginRegistrar())->ignoresFlexForm($plugin));
    }

    protected function createTypo3VersionStub(int $majorVersion): Typo3Version
    {
        $typo3Version = self::createStub(Typo3Version::class);
        $typo3Version->method('getMajorVersion')->willReturn($majorVersion);

        return $typo3Version;
    }
}
