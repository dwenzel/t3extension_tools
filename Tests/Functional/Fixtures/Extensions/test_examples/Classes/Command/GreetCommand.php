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

namespace DWenzel\T3extensionTools\TestExamples\Command;

use DWenzel\T3extensionTools\Command\ArgumentAwareInterface;
use DWenzel\T3extensionTools\Command\OptionAwareInterface;
use DWenzel\T3extensionTools\TestExamples\Command\Argument\NameArgument;
use DWenzel\T3extensionTools\TestExamples\Command\Option\GreetingOption;
use DWenzel\T3extensionTools\Traits\Command\ArgumentAwareTrait;
use DWenzel\T3extensionTools\Traits\Command\ConfigureTrait;
use DWenzel\T3extensionTools\Traits\Command\OptionAwareTrait;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

/**
 * Command with an argument and an option, configured by ConfigureTrait.
 */
class GreetCommand extends Command implements ArgumentAwareInterface, OptionAwareInterface
{
    use ArgumentAwareTrait;
    use ConfigureTrait;
    use OptionAwareTrait;

    public const string MESSAGE_DESCRIPTION_COMMAND = 'Greets someone';
    public const string MESSAGE_HELP_COMMAND = 'Prints a greeting for the given name';

    /**
     * @var string[]
     */
    protected static array $argumentsToConfigure = [
        NameArgument::class,
    ];

    /**
     * @var string[]
     */
    protected static array $optionsToConfigure = [
        GreetingOption::class,
    ];

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $output->writeln(
            $input->getOption(GreetingOption::NAME) . ' ' . $input->getArgument(NameArgument::NAME)
        );
        return Command::SUCCESS;
    }
}
