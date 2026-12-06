<?php

declare(strict_types=1);

/*
 * This file is part of the "t3extension_tools" extension for TYPO3 CMS.
 *
 * It is free software; you can redistribute it and/or modify it under
 * the terms of the GNU General Public License, either version 2
 * of the License, or any later version (GPL-2.0-or-later).
 */

namespace DWenzel\T3extensionTools\Tests\Unit\Command;

use DWenzel\T3extensionTools\Command\ExampleUpgradeWizard;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use TYPO3\CMS\Install\Attribute\UpgradeWizard;
use TYPO3\CMS\Install\Updates\DatabaseUpdatedPrerequisite;
use TYPO3\CMS\Install\Updates\UpgradeWizardInterface;

class ExampleUpgradeWizardTest extends TestCase
{
    #[Test]
    public function implementsUpgradeWizardInterface(): void
    {
        self::assertInstanceOf(UpgradeWizardInterface::class, new ExampleUpgradeWizard());
    }

    #[Test]
    public function isRegisteredByUpgradeWizardAttribute(): void
    {
        $attributes = (new \ReflectionClass(ExampleUpgradeWizard::class))
            ->getAttributes(UpgradeWizard::class);

        self::assertCount(1, $attributes);
        self::assertSame(ExampleUpgradeWizard::IDENTIFIER, $attributes[0]->newInstance()->identifier);
    }

    /**
     * @return array<string, array{string, mixed}>
     */
    public static function accessorDataProvider(): array
    {
        return [
            'title' => ['getTitle', ExampleUpgradeWizard::TITLE],
            'description' => ['getDescription', ExampleUpgradeWizard::DESCRIPTION],
            'prerequisites' => ['getPrerequisites', [DatabaseUpdatedPrerequisite::class]],
        ];
    }

    #[Test]
    #[DataProvider('accessorDataProvider')]
    public function accessorReturnsValueOfConstant(string $method, mixed $expected): void
    {
        self::assertSame($expected, (new ExampleUpgradeWizard())->$method());
    }

    #[Test]
    public function updateIsNotNecessary(): void
    {
        self::assertFalse((new ExampleUpgradeWizard())->updateNecessary());
    }

    #[Test]
    public function executeUpdateReturnsTrue(): void
    {
        self::assertTrue((new ExampleUpgradeWizard())->executeUpdate());
    }
}
