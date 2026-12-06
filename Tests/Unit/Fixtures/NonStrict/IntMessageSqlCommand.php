<?php

// No strict types: consuming packages may omit the declaration.

/*
 * This file is part of the "t3extension_tools" extension for TYPO3 CMS.
 *
 * It is free software; you can redistribute it and/or modify it under
 * the terms of the GNU General Public License, either version 2
 * of the License, or any later version (GPL-2.0-or-later).
 */

namespace DWenzel\T3extensionTools\Tests\Unit\Fixtures\NonStrict;

use DWenzel\T3extensionTools\Command\Option\ConnectionOption;
use DWenzel\T3extensionTools\Command\OptionAwareInterface;
use DWenzel\T3extensionTools\Traits\Command\ConfigureTrait;
use DWenzel\T3extensionTools\Traits\Command\ExecuteSqlTrait;
use DWenzel\T3extensionTools\Traits\Command\OptionAwareTrait;
use Symfony\Component\Console\Command\Command;

/**
 * Uses ExecuteSqlTrait with int message constants.
 */
class IntMessageSqlCommand extends Command implements OptionAwareInterface
{
    use ConfigureTrait;
    use OptionAwareTrait;
    use ExecuteSqlTrait;

    public const SQL_FILE_PATH = 'statements.sql';
    public const MESSAGE_DESCRIPTION_COMMAND = 'Fixture command';
    public const MESSAGE_HELP_COMMAND = 'Fixture command with int messages';
    public const OPTION_CONNECTION = ConnectionOption::NAME;
    public const MESSAGE_STARTING = 6701;
    public const ERROR_MISSING_CONNECTION = 6702;
    public const ERROR_SQL_EXECUTION_FAILED = 6703;
    public const MESSAGE_SUCCESS = 6704;

    /**
     * @var array|string[]
     */
    protected static array $optionsToConfigure = [
        ConnectionOption::class,
    ];

    protected function readSqlFile(string $path): ?string
    {
        return 'SELECT 1;';
    }
}
