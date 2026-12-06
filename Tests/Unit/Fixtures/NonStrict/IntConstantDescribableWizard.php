<?php

// No strict types: consuming packages may omit the declaration.

namespace DWenzel\T3extensionTools\Tests\Unit\Fixtures\NonStrict;

use DWenzel\T3extensionTools\Update\DescribableTrait;

/**
 * Uses the deprecated DescribableTrait.
 */
class IntConstantDescribableWizard
{
    use DescribableTrait;

    public const TITLE = 1;
    public const IDENTIFIER = 2;
    public const DESCRIPTION = 3;
    public const PREREQUISITES = [];
}
