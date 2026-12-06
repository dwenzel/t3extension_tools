<?php

declare(strict_types=1);

/*
 * This file is part of the "t3extension_tools" extension for TYPO3 CMS.
 *
 * It is free software; you can redistribute it and/or modify it under
 * the terms of the GNU General Public License, either version 2
 * of the License, or any later version (GPL-2.0-or-later).
 */

namespace DWenzel\T3extensionTools\Tests\Unit\Documentation;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * Code examples in Documentation/ that are marked with a comment
 *
 *     ..  example-source: <path relative to the repository root>
 *
 * followed by a code-block must be an unchanged part of that file. Only
 * the indentation of the whole example may differ, e.g. for an entry below
 * "services:" in a Services.yaml. The files are fixtures used by the tests
 * (or configuration of this extension), so the examples are covered by
 * tests.
 *
 * The renderer does not include files outside Documentation/, so the
 * examples are copied and this test detects differences.
 */
class DocumentationExamplesTest extends TestCase
{
    private const ROOT = __DIR__ . '/../../../';
    private const MARKER = '/^\.\.  example-source: (\S+)\s*$/';
    private const CODE_BLOCK = '/^\.\.  code-block::/';
    private const DIRECTIVE_OPTION = '/^    :[\w-]+:/';
    private const INDENT = '    ';
    private const INDENTATIONS = ['', '  ', '    '];

    /**
     * @return array<string, array{string, string}>
     */
    public static function exampleDataProvider(): array
    {
        $examples = [];
        $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator(self::ROOT . 'Documentation'));
        foreach ($files as $file) {
            if (!$file instanceof \SplFileInfo || $file->getExtension() !== 'rst') {
                continue;
            }
            $lines = file($file->getPathname(), FILE_IGNORE_NEW_LINES);
            self::assertIsArray($lines);
            $documentPath = substr($file->getPathname(), strlen(self::ROOT));
            foreach ($lines as $number => $line) {
                if (preg_match(self::MARKER, $line, $matches) === 1) {
                    $label = sprintf('%s:%d', $documentPath, $number + 1);
                    $examples[$label] = [$matches[1], self::extractCodeBlock($lines, $number, $label)];
                }
            }
        }
        ksort($examples);

        return $examples;
    }

    #[Test]
    #[DataProvider('exampleDataProvider')]
    public function exampleIsPartOfSourceFile(string $sourcePath, string $example): void
    {
        $source = self::ROOT . $sourcePath;
        self::assertFileExists($source);
        $content = (string)file_get_contents($source);

        foreach (self::INDENTATIONS as $indentation) {
            $indented = preg_replace('/^(?=.)/m', $indentation, $example);
            if (str_contains($content, (string)$indented)) {
                $this->addToAssertionCount(1);
                return;
            }
        }
        // fails and shows the difference
        self::assertStringContainsString($example, $content);
    }

    /**
     * Returns the content of the code-block after the marker in line
     * $markerLine, without indentation.
     *
     * @param list<string> $lines
     */
    private static function extractCodeBlock(array $lines, int $markerLine, string $label): string
    {
        $position = $markerLine + 1;
        while (($lines[$position] ?? null) === '') {
            $position++;
        }
        self::assertMatchesRegularExpression(
            self::CODE_BLOCK,
            $lines[$position] ?? '',
            $label . ': no code-block after the marker'
        );
        $position++;
        while (preg_match(self::DIRECTIVE_OPTION, $lines[$position] ?? '') === 1) {
            $position++;
        }

        $code = [];
        for ($count = count($lines); $position < $count; $position++) {
            $line = $lines[$position];
            if ($line !== '' && !str_starts_with($line, self::INDENT)) {
                break;
            }
            $code[] = substr($line, strlen(self::INDENT));
        }
        $example = trim(implode("\n", $code), "\n");
        self::assertNotSame('', $example, $label . ': empty code-block');

        return $example;
    }
}
