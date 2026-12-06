<?php

declare(strict_types=1);

namespace DWenzel\T3extensionTools\Tests\Unit\Fixtures\Command;

use DWenzel\T3extensionTools\Command\ArgumentAwareInterface;
use DWenzel\T3extensionTools\Command\OptionAwareInterface;
use DWenzel\T3extensionTools\Traits\Command\ArgumentAwareTrait;
use DWenzel\T3extensionTools\Traits\Command\ConfigureTrait;
use DWenzel\T3extensionTools\Traits\Command\OptionAwareTrait;
use Symfony\Component\Console\Command\Command;

/**
 * Command with arguments and options set per test
 */
class ConfigurableCommand extends Command implements ArgumentAwareInterface, OptionAwareInterface
{
    use ArgumentAwareTrait;
    use ConfigureTrait;
    use OptionAwareTrait;

    public const MESSAGE_DESCRIPTION_COMMAND = 'Configurable command';
    public const MESSAGE_HELP_COMMAND = 'Help of the configurable command';

    /**
     * @var array<string>
     */
    protected static array $argumentsToConfigure = [];

    /**
     * @var array<string>
     */
    protected static array $optionsToConfigure = [];

    /**
     * @param array<string> $arguments
     * @param array<string> $options
     */
    public static function create(array $arguments, array $options): self
    {
        static::$argumentsToConfigure = $arguments;
        static::$optionsToConfigure = $options;

        return new self('test:configurable');
    }
}
