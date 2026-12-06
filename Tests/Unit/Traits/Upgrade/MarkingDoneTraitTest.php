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

use DWenzel\T3extensionTools\Tests\Unit\Fixtures\Upgrade\MarkingDoneWizard;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use TYPO3\CMS\Core\Registry;
use TYPO3\CMS\Core\Utility\GeneralUtility;

class MarkingDoneTraitTest extends TestCase
{
    protected function tearDown(): void
    {
        GeneralUtility::purgeInstances();
        parent::tearDown();
    }

    #[Test]
    public function markWizardAsDoneWritesClassNameToRegistry(): void
    {
        $registry = $this->createMock(Registry::class);
        $registry->expects($this->once())
            ->method('set')
            ->with('installUpdate', MarkingDoneWizard::class, 1);
        GeneralUtility::setSingletonInstance(Registry::class, $registry);

        (new MarkingDoneWizard())->markAsDone();
    }
}
