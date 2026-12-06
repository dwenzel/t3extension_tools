<?php

/*
 * This file is part of the "t3extension_tools" extension for TYPO3 CMS.
 *
 * It is free software; you can redistribute it and/or modify it under
 * the terms of the GNU General Public License, either version 2
 * of the License, or any later version (GPL-2.0-or-later).
 */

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
