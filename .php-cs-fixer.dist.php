<?php

declare(strict_types=1);

$config = \TYPO3\CodingStandards\CsFixerConfig::create();
$config->addRules([
    'declare_strict_types' => true,
]);
$config->getFinder()->in(__DIR__ . '/Classes');
$config->getFinder()->in(__DIR__ . '/Configuration');
$config->getFinder()->in(__DIR__ . '/Tests');

return $config;
