<?php

// No strict types: consuming packages may omit the declaration.

namespace DWenzel\T3extensionTools\Tests\Unit\Fixtures\NonStrict;

use DWenzel\T3extensionTools\Traits\Command\ConfigureTrait;
use DWenzel\T3extensionTools\Traits\Command\ExecuteSqlTrait;
use Symfony\Component\Console\Command\Command;

class IntConstantCommand extends Command
{
    use ConfigureTrait;
    use ExecuteSqlTrait;

    public const MESSAGE_DESCRIPTION_COMMAND = 1;
    public const MESSAGE_HELP_COMMAND = 2;
    public const SQL_FILE_PATH = 3;
    public const OPTION_CONNECTION = 'connection';
    public const MESSAGE_STARTING = 'starting';
    public const MESSAGE_SUCCESS = 'success';
    public const ERROR_MISSING_CONNECTION = 'missing connection';
    public const ERROR_SQL_EXECUTION_FAILED = 'execution failed';

    public function sqlFilePath(): string
    {
        return $this->getSqlFilePath();
    }
}
