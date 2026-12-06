<?php

declare(strict_types=1);

/*
 * This file is part of the "t3extension_tools" extension for TYPO3 CMS.
 *
 * It is free software; you can redistribute it and/or modify it under
 * the terms of the GNU General Public License, either version 2
 * of the License, or any later version (GPL-2.0-or-later).
 */

namespace DWenzel\T3extensionTools\Tests\Functional\Command;

use DWenzel\T3extensionTools\TestExamples\Command\Argument\NameArgument;
use DWenzel\T3extensionTools\TestExamples\Command\GreetCommand;
use DWenzel\T3extensionTools\TestExamples\Command\Option\GreetingOption;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Component\Console\Exception\RuntimeException;
use Symfony\Component\Console\Tester\CommandTester;
use TYPO3\CMS\Core\Console\CommandRegistry;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

/**
 * ConfigureTrait, ArgumentAwareTrait and OptionAwareTrait, used by the
 * command of the fixture extension "test_examples". The command is the
 * example in Documentation/Developer/Commands.rst.
 */
class GreetCommandTest extends FunctionalTestCase
{
    protected array $coreExtensionsToLoad = ['install'];

    protected array $testExtensionsToLoad = [
        't3extension_tools',
        __DIR__ . '/../Fixtures/Extensions/test_examples',
    ];

    protected bool $initializeDatabase = false;

    #[Test]
    public function commandIsRegisteredWithTheNameOfTheServiceTag(): void
    {
        $registry = $this->get(CommandRegistry::class);

        self::assertTrue($registry->has('test-examples:greet'));
        self::assertInstanceOf(GreetCommand::class, $registry->get('test-examples:greet'));
    }

    #[Test]
    public function descriptionAndHelpAreTakenFromTheConstants(): void
    {
        $command = new GreetCommand();

        self::assertSame(GreetCommand::MESSAGE_DESCRIPTION_COMMAND, $command->getDescription());
        self::assertSame(GreetCommand::MESSAGE_HELP_COMMAND, $command->getHelp());
    }

    #[Test]
    public function argumentIsDefinedByTheArgumentClass(): void
    {
        $argument = (new GreetCommand())->getDefinition()->getArgument(NameArgument::NAME);

        self::assertTrue($argument->isRequired());
        self::assertSame(NameArgument::DESCRIPTION, $argument->getDescription());
    }

    #[Test]
    public function optionIsDefinedByTheOptionClass(): void
    {
        $option = (new GreetCommand())->getDefinition()->getOption(GreetingOption::NAME);

        self::assertSame(GreetingOption::SHORTCUT, $option->getShortcut());
        self::assertTrue($option->isValueRequired());
        self::assertSame(GreetingOption::DESCRIPTION, $option->getDescription());
        self::assertSame(GreetingOption::DEFAULT, $option->getDefault());
    }

    #[Test]
    public function commandPrintsGreetingWithDefaultValueOfOption(): void
    {
        $tester = new CommandTester(new GreetCommand());

        self::assertSame(0, $tester->execute([NameArgument::NAME => 'World']));
        self::assertSame('Hello World' . PHP_EOL, $tester->getDisplay());
    }

    #[Test]
    public function commandPrintsGreetingGivenByShortcut(): void
    {
        $tester = new CommandTester(new GreetCommand());

        $tester->execute([NameArgument::NAME => 'World', '-' . GreetingOption::SHORTCUT => 'Hi']);

        self::assertSame('Hi World' . PHP_EOL, $tester->getDisplay());
    }

    #[Test]
    public function missingArgumentIsRejected(): void
    {
        $this->expectException(RuntimeException::class);

        (new CommandTester(new GreetCommand()))->execute([]);
    }
}
