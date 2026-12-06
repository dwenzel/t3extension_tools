<?php

declare(strict_types=1);

namespace DWenzel\T3extensionTools\Tests\Unit\Utility;

use DWenzel\T3extensionTools\Utility\TypeConversion;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class TypeConversionTest extends TestCase
{
    /**
     * @return array<string, array{mixed, mixed}>
     */
    public static function scalarToStringDataProvider(): array
    {
        return [
            'string' => ['a', 'a'],
            'int' => [90, '90'],
            'float' => [1.5, '1.5'],
            'true' => [true, '1'],
            'false' => [false, ''],
            'null is unchanged' => [null, null],
            'array is unchanged' => [['a'], ['a']],
        ];
    }

    #[Test]
    #[DataProvider('scalarToStringDataProvider')]
    public function scalarToStringConvertsScalarValues(mixed $value, mixed $expected): void
    {
        self::assertSame($expected, TypeConversion::scalarToString($value));
    }

    /**
     * @return array<string, array{mixed, mixed}>
     */
    public static function numericToIntDataProvider(): array
    {
        return [
            'int' => [2, 2],
            'numeric string' => ['4', 4],
            'float' => [8.0, 8],
            'true' => [true, 1],
            'null is unchanged' => [null, null],
            'non-numeric string is unchanged' => ['a', 'a'],
            'array is unchanged' => [[1], [1]],
        ];
    }

    #[Test]
    #[DataProvider('numericToIntDataProvider')]
    public function numericToIntConvertsNumericValues(mixed $value, mixed $expected): void
    {
        self::assertSame($expected, TypeConversion::numericToInt($value));
    }
}
