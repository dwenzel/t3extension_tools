<?php

// No strict types: consuming packages may omit the declaration.

namespace DWenzel\T3extensionTools\Tests\Unit\Fixtures\NonStrict;

use DWenzel\T3extensionTools\Command\Option\InputOptionInterface;
use DWenzel\T3extensionTools\Traits\Command\Option\InputOptionTrait;

class IntConstantOption implements InputOptionInterface
{
    use InputOptionTrait;

    public const NAME = 2024;
    public const MODE = 4.0;
    public const DESCRIPTION = 42;
    public const SHORTCUT = 1;
    public const DEFAULT = null;
}
