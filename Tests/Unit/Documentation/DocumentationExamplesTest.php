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
    private const MARKER_TEXT = 'example-source:';
    private const MARKER = '/^( *)\.\. {1,2}example-source: (\S+)\s*$/';
    private const CODE_BLOCK = '/^\.\. {1,2}code-block::/';
    private const DIRECTIVE_OPTION = '/^    :[\w-]+:/';
    private const INDENT = '    ';
    private const INDENTATIONS = ['', '  ', '    '];

    /**
     * Each line containing "example-source:" is one data set. A line that
     * is not a valid marker, or a marker without a code-block, yields an
     * error, so that no example is skipped unnoticed.
     *
     * @return array<string, array{?string, ?string, ?string}> source path, example, error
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
            if ($lines === false) {
                continue;
            }
            $documentPath = substr($file->getPathname(), strlen(self::ROOT));
            foreach ($lines as $number => $line) {
                if (!str_contains($line, self::MARKER_TEXT)) {
                    continue;
                }
                $label = sprintf('%s:%d', $documentPath, $number + 1);
                if (preg_match(self::MARKER, $line, $matches) !== 1) {
                    $examples[$label] = [null, null, 'invalid marker, expected "..  example-source: <path>"'];
                    continue;
                }
                try {
                    $examples[$label] = [$matches[2], self::extractCodeBlock($lines, $number, $matches[1]), null];
                } catch (\UnexpectedValueException $exception) {
                    $examples[$label] = [$matches[2], null, $exception->getMessage()];
                }
            }
        }
        ksort($examples);

        return $examples;
    }

    #[Test]
    #[DataProvider('exampleDataProvider')]
    public function exampleIsPartOfSourceFile(?string $sourcePath, ?string $example, ?string $error): void
    {
        self::assertNull($error, (string)$error);
        self::assertIsString($sourcePath);
        self::assertIsString($example);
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
     * $markerLine, without the indentation of the marker and of the block.
     *
     * @param list<string> $lines
     * @throws \UnexpectedValueException
     */
    private static function extractCodeBlock(array $lines, int $markerLine, string $markerIndent): string
    {
        $unindented = static function (?string $line) use ($markerIndent): ?string {
            if ($line === null || !str_starts_with($line, $markerIndent)) {
                return null;
            }
            return substr($line, strlen($markerIndent));
        };

        $position = $markerLine + 1;
        while (($lines[$position] ?? null) === '') {
            $position++;
        }
        if (preg_match(self::CODE_BLOCK, (string)$unindented($lines[$position] ?? null)) !== 1) {
            throw new \UnexpectedValueException('no code-block after the marker', 1796515301);
        }
        $position++;
        while (preg_match(self::DIRECTIVE_OPTION, (string)$unindented($lines[$position] ?? null)) === 1) {
            $position++;
        }

        $code = [];
        for ($count = count($lines); $position < $count; $position++) {
            $line = $lines[$position];
            if ($line === '') {
                $code[] = '';
                continue;
            }
            $content = $unindented($line);
            if ($content === null || !str_starts_with($content, self::INDENT)) {
                break;
            }
            $code[] = substr($content, strlen(self::INDENT));
        }
        $example = trim(implode("\n", $code), "\n");
        if ($example === '') {
            throw new \UnexpectedValueException('empty code-block', 1796515302);
        }

        return $example;
    }
}
