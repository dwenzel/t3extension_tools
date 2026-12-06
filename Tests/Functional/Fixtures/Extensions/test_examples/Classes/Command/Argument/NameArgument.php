<?php

declare(strict_types=1);

/*
 * This file is part of the "t3extension_tools" extension for TYPO3 CMS.
 *
 * It is free software; you can redistribute it and/or modify it under
 * the terms of the GNU General Public License, either version 2
 * of the License, or any later version (GPL-2.0-or-later).
 */

// Example in Documentation/Developer/Commands.rst, checked by
// DocumentationExamplesTest: keep both in sync.

namespace DWenzel\T3extensionTools\TestExamples\Command\Argument;

use DWenzel\T3extensionTools\Command\Argument\InputArgumentInterface;
use DWenzel\T3extensionTools\Traits\Command\Argument\InputArgumentTrait;
use Symfony\Component\Console\Input\InputArgument;

/**
 * Argument of GreetCommand.
 */
class NameArgument implements InputArgumentInterface
{
    use InputArgumentTrait;

    public const NAME = 'name';
    public const DESCRIPTION = 'Name to greet';
    public const MODE = InputArgument::REQUIRED;
    public const DEFAULT = null;
}
