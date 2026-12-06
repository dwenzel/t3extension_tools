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

use DWenzel\T3extensionTools\Command\ExampleCommand;
use DWenzel\T3extensionTools\Traits\Command\ExecuteSqlTrait;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\IgnoreDeprecations;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Tester\CommandTester;
use TYPO3\CMS\Core\Console\CommandRegistry;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

/**
 * The deprecated ExampleCommand keeps working and reports its deprecation.
 * The traits it uses are tested with the fixture extension "test_examples",
 * see ExecuteSqlCommandTest.
 */
class ExampleCommandTest extends FunctionalTestCase
{
    private const EXIT_MISSING_CONNECTION = 1_641_390_076;
    private const DEPRECATION_MESSAGE = ExampleCommand::class . ' (t3extension-tools:example)'
        . ' is deprecated since t3extension_tools 7.1 and will be removed in 8.0.'
        . ' Use ' . ExecuteSqlTrait::class . ' in a command of your own instead.';

    protected array $coreExtensionsToLoad = ['install'];
    protected array $testExtensionsToLoad = ['t3extension_tools'];

    private string|false $columns = false;

    protected function setUp(): void
    {
        parent::setUp();
        // fixed console width, so that the output is wrapped the same way everywhere
        $this->columns = getenv('COLUMNS');
        putenv('COLUMNS=120');
    }

    protected function tearDown(): void
    {
        putenv($this->columns === false ? 'COLUMNS' : 'COLUMNS=' . $this->columns);
        parent::tearDown();
    }

    #[Test]
    public function commandIsRegistered(): void
    {
        $registry = $this->get(CommandRegistry::class);

        self::assertTrue($registry->has(ExampleCommand::DEFAULT_NAME));
    }

    #[Test]
    public function commandDefinesArgumentAsBefore(): void
    {
        $definition = (new ExampleCommand())->getDefinition();

        self::assertSame(['exampleArgument'], array_keys($definition->getArguments()));
        $argument = $definition->getArgument('exampleArgument');
        self::assertFalse($argument->isRequired());
        self::assertFalse($argument->isArray());
        self::assertNull($argument->getDefault());
    }

    /**
     * @return array<string, array{string, string, bool, bool, string|null}>
     */
    public static function optionDataProvider(): array
    {
        return [
            'example option' => ['exampleOption', 'eOpt', true, false, null],
            'connection option' => ['connection', 'c', false, true, 'Default'],
        ];
    }

    #[Test]
    #[DataProvider('optionDataProvider')]
    public function commandDefinesOptionAsBefore(
        string $name,
        string $shortcut,
        bool $valueRequired,
        bool $valueOptional,
        ?string $default,
    ): void {
        $definition = (new ExampleCommand())->getDefinition();

        self::assertSame(['exampleOption', 'connection'], array_keys($definition->getOptions()));
        $option = $definition->getOption($name);
        self::assertSame($shortcut, $option->getShortcut());
        self::assertSame($valueRequired, $option->isValueRequired());
        self::assertSame($valueOptional, $option->isValueOptional());
        self::assertSame($default, $option->getDefault());
    }

    #[Test]
    #[IgnoreDeprecations('is deprecated since t3extension_tools')]
    public function runExecutesExampleSqlFileAndReportsDeprecationOnStderr(): void
    {
        $this->expectUserDeprecationMessage(self::DEPRECATION_MESSAGE);
        $tester = new CommandTester(new ExampleCommand());

        $exitCode = $tester->execute([], ['capture_stderr_separately' => true]);

        self::assertSame(0, $exitCode);
        self::assertStringContainsString(self::DEPRECATION_MESSAGE, $this->normalize($tester->getErrorOutput()));
        self::assertStringNotContainsString('deprecated', $tester->getDisplay());
    }

    #[Test]
    #[IgnoreDeprecations('is deprecated since t3extension_tools')]
    public function deprecationIsReportedBeforeConnectionIsChecked(): void
    {
        $this->expectUserDeprecationMessage(self::DEPRECATION_MESSAGE);
        $tester = new CommandTester(new ExampleCommand());

        $exitCode = $tester->execute(
            ['--' . ExampleCommand::OPTION_CONNECTION => 'DoesNotExist'],
            ['capture_stderr_separately' => true]
        );

        self::assertSame(self::EXIT_MISSING_CONNECTION, $exitCode);
        self::assertStringContainsString(self::DEPRECATION_MESSAGE, $this->normalize($tester->getErrorOutput()));
    }

    #[Test]
    #[IgnoreDeprecations('is deprecated since t3extension_tools')]
    public function deprecationNoticeIsNotPrintedWithQuietVerbosity(): void
    {
        $this->expectUserDeprecationMessage(self::DEPRECATION_MESSAGE);
        $tester = new CommandTester(new ExampleCommand());

        $exitCode = $tester->execute(
            [],
            ['capture_stderr_separately' => true, 'verbosity' => OutputInterface::VERBOSITY_QUIET]
        );

        self::assertSame(0, $exitCode);
        self::assertSame('', $tester->getErrorOutput());
    }

    /**
     * Returns the output with line breaks and block formatting removed.
     */
    private function normalize(string $output): string
    {
        return (string)preg_replace('/\s+/', ' ', str_replace('[WARNING]', '', $output));
    }
}
