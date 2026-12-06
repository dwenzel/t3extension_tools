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

namespace DWenzel\T3extensionTools\TestExamples\Command\Option;

use DWenzel\T3extensionTools\Command\Option\InputOptionInterface;
use DWenzel\T3extensionTools\Traits\Command\Option\InputOptionTrait;
use Symfony\Component\Console\Input\InputOption;

/**
 * Option of GreetCommand.
 */
class GreetingOption implements InputOptionInterface
{
    use InputOptionTrait;

    public const NAME = 'greeting';
    public const SHORTCUT = 'g';
    public const DESCRIPTION = 'Greeting to use';
    public const MODE = InputOption::VALUE_REQUIRED;
    public const DEFAULT = 'Hello';
}
