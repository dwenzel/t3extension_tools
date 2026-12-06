<?php

// No strict types: consuming packages may omit the declaration.

namespace DWenzel\T3extensionTools\Tests\Unit\Fixtures\NonStrict;

use DWenzel\T3extensionTools\Command\Argument\InputArgumentInterface;
use DWenzel\T3extensionTools\Traits\Command\Argument\InputArgumentTrait;

class IntConstantArgument implements InputArgumentInterface
{
    use InputArgumentTrait;

    public const NAME = 2024;
    public const MODE = '2';
    public const DESCRIPTION = 42;
    public const DEFAULT = 7;
}
