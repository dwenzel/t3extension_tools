<?php

declare(strict_types=1);

namespace DWenzel\T3extensionTools\Tests\Unit\Service;

use DWenzel\T3extensionTools\Configuration\InvalidConfigurationException;
use DWenzel\T3extensionTools\Service\PluginTypeResolver;
use DWenzel\T3extensionTools\Tests\Unit\Fixtures\Plugin\TypedPlugin;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use TYPO3\CMS\Core\Information\Typo3Version;

class PluginTypeResolverTest extends TestCase
{
    /**
     * @return array<string, array{int, list<string>}>
     */
    public static function allowedPluginTypesDataProvider(): array
    {
        return [
            'TYPO3 13' => [13, ['CType', 'list_type']],
            'TYPO3 14' => [14, ['CType']],
            'TYPO3 15' => [15, ['CType']],
        ];
    }

    /**
     * @param list<string> $expected
     */
    #[Test]
    #[DataProvider('allowedPluginTypesDataProvider')]
    public function getAllowedPluginTypesReturnsTypesSupportedByTypo3Version(int $majorVersion, array $expected): void
    {
        $subject = new PluginTypeResolver($this->createTypo3VersionStub($majorVersion));

        self::assertSame($expected, $subject->getAllowedPluginTypes());
    }

    #[Test]
    public function getAllowedPluginTypesUsesInstalledTypo3VersionByDefault(): void
    {
        $expected = (new PluginTypeResolver(new Typo3Version()))->getAllowedPluginTypes();

        self::assertSame($expected, (new PluginTypeResolver())->getAllowedPluginTypes());
    }

    /**
     * @return array<string, array{int, string, string}>
     */
    public static function validPluginTypeDataProvider(): array
    {
        return [
            'empty type on TYPO3 13' => [13, '', 'CType'],
            'empty type on TYPO3 14' => [14, '', 'CType'],
            'CType on TYPO3 13' => [13, 'CType', 'CType'],
            'CType on TYPO3 14' => [14, 'CType', 'CType'],
            'list_type on TYPO3 13' => [13, 'list_type', 'list_type'],
        ];
    }

    #[Test]
    #[DataProvider('validPluginTypeDataProvider')]
    public function resolvePluginTypeReturnsTypeToConfigure(int $majorVersion, string $type, string $expected): void
    {
        $subject = new PluginTypeResolver($this->createTypo3VersionStub($majorVersion));

        self::assertSame($expected, $subject->resolvePluginType(new TypedPlugin($type)));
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
            'lower case ctype on TYPO3 14' => [14, 'ctype', '"CType"'],
            'list on TYPO3 13' => [13, 'list', '"CType", "list_type"'],
            'blank type on TYPO3 14' => [14, ' ', '"CType"'],
        ];
    }

    #[Test]
    #[DataProvider('invalidPluginTypeDataProvider')]
    public function resolvePluginTypeThrowsExceptionNamingPluginClassAndAllowedValues(
        int $majorVersion,
        string $type,
        string $allowedValues,
    ): void {
        $subject = new PluginTypeResolver($this->createTypo3VersionStub($majorVersion));

        $this->expectException(InvalidConfigurationException::class);
        $this->expectExceptionCode(1796515202);
        $this->expectExceptionMessage(
            sprintf('Plugin type "%s" of %s is not supported. Allowed values: %s', $type, TypedPlugin::class, $allowedValues)
        );

        $subject->resolvePluginType(new TypedPlugin($type));
    }

    protected function createTypo3VersionStub(int $majorVersion): Typo3Version
    {
        $typo3Version = self::createStub(Typo3Version::class);
        $typo3Version->method('getMajorVersion')->willReturn($majorVersion);

        return $typo3Version;
    }
}
