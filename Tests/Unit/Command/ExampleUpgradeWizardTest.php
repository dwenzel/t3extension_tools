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
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use TYPO3\CMS\Install\Updates\UpgradeWizardInterface;

/**
 * The deprecated ExampleUpgradeWizard is not registered. UpgradeWizardTrait is
 * tested with the fixture extension "test_examples", see UpgradeWizardTraitTest.
 */
class ExampleUpgradeWizardTest extends TestCase
{
    #[Test]
    public function implementsUpgradeWizardInterface(): void
    {
        self::assertInstanceOf(UpgradeWizardInterface::class, new ExampleUpgradeWizard());
    }

    #[Test]
    public function hasNoAttributeToRegisterIt(): void
    {
        self::assertSame([], (new \ReflectionClass(ExampleUpgradeWizard::class))->getAttributes());
    }
}
