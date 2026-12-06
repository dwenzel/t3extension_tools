<?php

declare(strict_types=1);

/*
 * This file is part of the "t3extension_tools" extension for TYPO3 CMS.
 *
 * It is free software; you can redistribute it and/or modify it under
 * the terms of the GNU General Public License, either version 2
 * of the License, or any later version (GPL-2.0-or-later).
 */

namespace DWenzel\T3extensionTools\Tests\Unit\Traits\Command;

use DWenzel\T3extensionTools\Command\Argument\AgeArgument;
use DWenzel\T3extensionTools\Command\Argument\DirectoryArgument;
use DWenzel\T3extensionTools\Command\Option\ConnectionOption;
use DWenzel\T3extensionTools\Tests\Unit\Fixtures\Command\ConfigurableCommand;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class ConfigureTraitTest extends TestCase
{
    #[Test]
    public function configureSetsDescriptionAndHelp(): void
    {
        $subject = ConfigurableCommand::create([], []);

        self::assertSame(ConfigurableCommand::MESSAGE_DESCRIPTION_COMMAND, $subject->getDescription());
        self::assertSame(ConfigurableCommand::MESSAGE_HELP_COMMAND, $subject->getHelp());
    }

    #[Test]
    public function configureAddsArgumentsWithTheirDefinition(): void
    {
        $subject = ConfigurableCommand::create([AgeArgument::class, DirectoryArgument::class], []);

        $definition = $subject->getDefinition();
        self::assertSame(['age', 'directory'], array_keys($definition->getArguments()));
        $age = $definition->getArgument('age');
        self::assertFalse($age->isRequired());
        self::assertSame(AgeArgument::DESCRIPTION, $age->getDescription());
        self::assertSame(AgeArgument::defaultValue(), $age->getDefault());
    }

    #[Test]
    public function configureAddsOptionsWithTheirDefinition(): void
    {
        $subject = ConfigurableCommand::create([], [ConnectionOption::class]);

        $option = $subject->getDefinition()->getOption(ConnectionOption::NAME);
        self::assertSame(ConnectionOption::SHORTCUT, $option->getShortcut());
        self::assertTrue($option->isValueOptional());
        self::assertSame(ConnectionOption::DESCRIPTION, $option->getDescription());
        self::assertSame(ConnectionOption::defaultValue(), $option->getDefault());
    }

    /**
     * @return array<string, array{array<string>, array<string>}>
     */
    public static function classesNotImplementingTheInterfaceDataProvider(): array
    {
        return [
            'option class as argument' => [[ConnectionOption::class], []],
            'argument class as option' => [[], [AgeArgument::class]],
            'unrelated class as argument' => [[\stdClass::class], []],
            'unrelated class as option' => [[], [\stdClass::class]],
        ];
    }

    /**
     * Classes not implementing InputArgumentInterface or InputOptionInterface
     * are skipped.
     *
     * @param array<string> $arguments
     * @param array<string> $options
     */
    #[Test]
    #[DataProvider('classesNotImplementingTheInterfaceDataProvider')]
    public function configureSkipsClassesNotImplementingTheInterface(array $arguments, array $options): void
    {
        $subject = ConfigurableCommand::create($arguments, $options);

        $definition = $subject->getDefinition();
        self::assertSame([], $definition->getArguments());
        self::assertSame([], $definition->getOptions());
    }
}
