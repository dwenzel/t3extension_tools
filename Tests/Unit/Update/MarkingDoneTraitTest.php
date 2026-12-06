<?php

declare(strict_types=1);

/*
 * This file is part of the "t3extension_tools" extension for TYPO3 CMS.
 *
 * It is free software; you can redistribute it and/or modify it under
 * the terms of the GNU General Public License, either version 2
 * of the License, or any later version (GPL-2.0-or-later).
 */

namespace DWenzel\T3extensionTools\Tests\Unit\Update;

use DWenzel\T3extensionTools\Tests\Unit\Fixtures\Upgrade\DeprecatedMarkingDoneWizard;
use DWenzel\T3extensionTools\Traits\Upgrade\MarkingDoneTrait as UpgradeMarkingDoneTrait;
use DWenzel\T3extensionTools\Update\MarkingDoneTrait;
use PHPUnit\Framework\Attributes\IgnoreDeprecations;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use TYPO3\CMS\Core\Registry;
use TYPO3\CMS\Core\Utility\GeneralUtility;

/**
 * The deprecated trait keeps working for existing consumers.
 */
class MarkingDoneTraitTest extends TestCase
{
    protected function tearDown(): void
    {
        GeneralUtility::purgeInstances();
        parent::tearDown();
    }

    #[Test]
    #[IgnoreDeprecations('is deprecated since t3extension_tools')]
    public function markWizardAsDoneWritesClassNameToRegistryAndTriggersDeprecation(): void
    {
        $this->expectUserDeprecationMessage(
            MarkingDoneTrait::class . ' (used by ' . DeprecatedMarkingDoneWizard::class . ')'
            . ' is deprecated since t3extension_tools 7.1 and will be removed in 8.0.'
            . ' Use ' . UpgradeMarkingDoneTrait::class . ' instead.'
        );
        $registry = $this->createMock(Registry::class);
        $registry->expects($this->once())
            ->method('set')
            ->with('installUpdate', DeprecatedMarkingDoneWizard::class, 1);
        GeneralUtility::setSingletonInstance(Registry::class, $registry);

        (new DeprecatedMarkingDoneWizard())->markAsDone();
    }
}
