<?php

declare(strict_types=1);

/*
 * This file is part of the "t3extension_tools" extension for TYPO3 CMS.
 *
 * It is free software; you can redistribute it and/or modify it under
 * the terms of the GNU General Public License, either version 2
 * of the License, or any later version (GPL-2.0-or-later).
 */

/**
 * Merges the line coverage of several Clover reports and fails below a threshold.
 *
 * A line counts as covered if any of the reports covers it, so the unit and
 * functional suites add up. Clover is used because its format is the same for
 * every supported PHPUnit version.
 *
 * Usage: php Tests/Build/check-coverage.php <threshold> <clover.xml> [<clover.xml> ...]
 */
if ($argc < 3 || !is_numeric($argv[1])) {
    fwrite(STDERR, 'Usage: php ' . $argv[0] . ' <threshold> <clover.xml> [<clover.xml> ...]' . PHP_EOL);
    exit(2);
}

$threshold = (float)$argv[1];
if ($threshold < 0 || $threshold > 100) {
    fwrite(STDERR, 'The threshold must be between 0 and 100, got ' . $argv[1] . PHP_EOL);
    exit(2);
}

/** @var array<string, array<int, bool>> $lines file => line number => covered */
$lines = [];

foreach (array_slice($argv, 2) as $reportFile) {
    $xml = is_file($reportFile) ? simplexml_load_file($reportFile) : false;
    if ($xml === false) {
        fwrite(STDERR, 'Cannot read Clover report ' . $reportFile . PHP_EOL);
        exit(2);
    }
    $reportLines = 0;
    foreach ($xml->xpath('//file') ?: [] as $file) {
        $name = (string)$file['name'];
        foreach ($file->line as $line) {
            if ((string)$line['type'] !== 'stmt') {
                continue;
            }
            $reportLines++;
            $number = (int)$line['num'];
            $lines[$name][$number] = ($lines[$name][$number] ?? false) || (int)$line['count'] > 0;
        }
    }
    // An empty report means a suite did not run or measured nothing
    if ($reportLines === 0) {
        fwrite(STDERR, 'The Clover report ' . $reportFile . ' contains no executable lines.' . PHP_EOL);
        exit(2);
    }
}

/**
 * Rounds down for output, so a value below the threshold is never shown as
 * reaching it (94.999 is shown as 94.99, not 95.00).
 */
function formatPercent(float $percent): string
{
    return sprintf('%.2f', floor($percent * 100) / 100);
}

ksort($lines);
$prefix = (string)getcwd() . DIRECTORY_SEPARATOR;
$total = 0;
$covered = 0;
$below = [];
foreach ($lines as $name => $fileLines) {
    $fileTotal = count($fileLines);
    $fileCovered = count(array_filter($fileLines));
    $total += $fileTotal;
    $covered += $fileCovered;
    $percent = 100 * $fileCovered / $fileTotal;
    if ($percent < $threshold) {
        $below[] = sprintf(
            '  %6s %%  %4d/%-4d  %s',
            formatPercent($percent),
            $fileCovered,
            $fileTotal,
            str_starts_with($name, $prefix) ? substr($name, strlen($prefix)) : $name
        );
    }
}

$percent = 100 * $covered / $total;
if ($below !== []) {
    echo 'Files below ' . $threshold . ' %:' . PHP_EOL . implode(PHP_EOL, $below) . PHP_EOL . PHP_EOL;
}
printf('Line coverage (combined): %s %% (%d/%d lines)' . PHP_EOL, formatPercent($percent), $covered, $total);

if ($percent < $threshold) {
    printf('Line coverage is below the threshold of %s %%.' . PHP_EOL, $threshold);
    exit(1);
}
printf('Line coverage meets the threshold of %s %%.' . PHP_EOL, $threshold);
