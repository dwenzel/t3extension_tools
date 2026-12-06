<?php

declare(strict_types=1);

/*
 * This file is part of the "t3extension_tools" extension for TYPO3 CMS.
 *
 * It is free software; you can redistribute it and/or modify it under
 * the terms of the GNU General Public License, either version 2
 * of the License, or any later version (GPL-2.0-or-later).
 */

namespace DWenzel\T3extensionTools\Tests\Unit\Traits\Upgrade;

use DWenzel\T3extensionTools\TestExamples\Upgrade\NoopUpgradeWizard;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use TYPO3\CMS\Install\Updates\DatabaseUpdatedPrerequisite;

/**
 * UpgradeWizardTrait, used by the upgrade wizard of the fixture extension
 * "test_examples".
 */
class UpgradeWizardTraitTest extends TestCase
{
    /**
     * @return array<string, array{string, mixed}>
     */
    public static function accessorDataProvider(): array
    {
        return [
            'title' => ['getTitle', NoopUpgradeWizard::TITLE],
            'description' => ['getDescription', NoopUpgradeWizard::DESCRIPTION],
            'prerequisites' => ['getPrerequisites', [DatabaseUpdatedPrerequisite::class]],
        ];
    }

    #[Test]
    #[DataProvider('accessorDataProvider')]
    public function accessorReturnsValueOfConstant(string $method, mixed $expected): void
    {
        self::assertSame($expected, (new NoopUpgradeWizard())->$method());
    }
}
