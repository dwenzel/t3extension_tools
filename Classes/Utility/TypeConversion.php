<?php

declare(strict_types=1);

namespace DWenzel\T3extensionTools\Utility;

/**
 * Converts values of constants and properties of consuming classes as PHP
 * did before the traits of this extension declared strict types.
 *
 * Values of other types are returned unchanged, so that a type error is
 * raised as before.
 *
 * @internal
 */
final class TypeConversion
{
    /**
     * Converts scalar values (int, float, bool) to string.
     */
    public static function scalarToString(mixed $value): mixed
    {
        return is_scalar($value) ? (string)$value : $value;
    }

    /**
     * Converts numeric strings, floats and booleans to int.
     */
    public static function numericToInt(mixed $value): mixed
    {
        return is_bool($value) || is_numeric($value) ? (int)$value : $value;
    }
}
