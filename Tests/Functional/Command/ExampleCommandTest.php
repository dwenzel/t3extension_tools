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
use PHPUnit\Framework\Attributes\Test;
use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\Console\Output\StreamOutput;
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

    #[Test]
    public function commandIsRegistered(): void
    {
        $registry = $this->get(CommandRegistry::class);

        self::assertTrue($registry->has(ExampleCommand::DEFAULT_NAME));
    }

    #[Test]
    public function runExecutesExampleSqlFileAndReportsDeprecation(): void
    {
        $this->expectUserDeprecationMessage(self::DEPRECATION_MESSAGE);
        $output = $this->createStreamOutput();

        $exitCode = (new ExampleCommand())->run(new ArrayInput([]), $output);

        self::assertSame(0, $exitCode);
        self::assertStringContainsString(self::DEPRECATION_MESSAGE, $this->readOutput($output));
    }

    #[Test]
    public function deprecationIsReportedBeforeConnectionIsChecked(): void
    {
        $this->expectUserDeprecationMessage(self::DEPRECATION_MESSAGE);
        $output = $this->createStreamOutput();

        $exitCode = (new ExampleCommand())->run(
            new ArrayInput(['--' . ExampleCommand::OPTION_CONNECTION => 'DoesNotExist']),
            $output
        );

        self::assertSame(self::EXIT_MISSING_CONNECTION, $exitCode);
        self::assertStringContainsString(self::DEPRECATION_MESSAGE, $this->readOutput($output));
    }

    private function createStreamOutput(): StreamOutput
    {
        $stream = fopen('php://memory', 'w+');
        self::assertIsResource($stream);

        return new StreamOutput($stream);
    }

    /**
     * Returns the output with line breaks and block formatting removed.
     */
    private function readOutput(StreamOutput $output): string
    {
        rewind($output->getStream());
        $content = str_replace('[WARNING]', '', (string)stream_get_contents($output->getStream()));

        return (string)preg_replace('/\s+/', ' ', $content);
    }
}
