<?php

declare(strict_types=1);

/*
 * This file is part of the TYPO3 CMS extension "t3extension_tools".
 *
 * Copyright (C) 2026 Dirk Wenzel
 *
 * This program is free software; you can redistribute it and/or
 * modify it under the terms of the GNU General Public License
 * as published by the Free Software Foundation; either version 2
 * of the License, or any later version.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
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
/** @var array<string, array<int, bool>> $lines file => line number => covered */
$lines = [];

foreach (array_slice($argv, 2) as $reportFile) {
    $xml = is_file($reportFile) ? simplexml_load_file($reportFile) : false;
    if ($xml === false) {
        fwrite(STDERR, 'Cannot read Clover report ' . $reportFile . PHP_EOL);
        exit(2);
    }
    foreach ($xml->xpath('//file') ?: [] as $file) {
        $name = (string)$file['name'];
        foreach ($file->line as $line) {
            if ((string)$line['type'] !== 'stmt') {
                continue;
            }
            $number = (int)$line['num'];
            $lines[$name][$number] = ($lines[$name][$number] ?? false) || (int)$line['count'] > 0;
        }
    }
}

if ($lines === []) {
    fwrite(STDERR, 'The Clover reports contain no executable lines.' . PHP_EOL);
    exit(2);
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
            '  %6.2f %%  %4d/%-4d  %s',
            $percent,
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
printf('Line coverage (combined): %.2f %% (%d/%d lines)' . PHP_EOL, $percent, $covered, $total);

// Compare the rounded value, so the printed number and the result agree.
if (round($percent, 2) < $threshold) {
    printf('Line coverage is below the threshold of %s %%.' . PHP_EOL, $threshold);
    exit(1);
}
printf('Line coverage meets the threshold of %s %%.' . PHP_EOL, $threshold);
