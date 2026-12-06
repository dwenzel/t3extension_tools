<?php

declare(strict_types=1);

/*
 * This file is part of the "t3extension_tools" extension for TYPO3 CMS.
 *
 * It is free software; you can redistribute it and/or modify it under
 * the terms of the GNU General Public License, either version 2
 * of the License, or any later version (GPL-2.0-or-later).
 */

namespace DWenzel\T3extensionTools\Tests\Functional\Upgrade;

use DWenzel\T3extensionTools\Command\ExampleUpgradeWizard;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

/**
 * The #[UpgradeWizard] attribute registers the example wizard.
 *
 * UpgradeWizardsService is internal and moved from EXT:install (TYPO3 13)
 * to EXT:core (TYPO3 14). It is used here to read the registered wizards only.
 */
class ExampleUpgradeWizardRegistrationTest extends FunctionalTestCase
{
    /**
     * Extension namespaces of UpgradeWizardsService in TYPO3 14 and 13
     */
    private const SERVICE_NAMESPACES = ['Core', 'Install'];

    protected array $coreExtensionsToLoad = ['install'];
    protected array $testExtensionsToLoad = ['t3extension_tools'];

    #[Test]
    public function exampleWizardIsRegisteredWithIdentifierFromAttribute(): void
    {
        $service = $this->get($this->upgradeWizardsServiceClass());

        self::assertContains(ExampleUpgradeWizard::IDENTIFIER, $service->getUpgradeWizardIdentifiers());
        self::assertInstanceOf(
            ExampleUpgradeWizard::class,
            $service->getUpgradeWizard(ExampleUpgradeWizard::IDENTIFIER)
        );
    }

    private function upgradeWizardsServiceClass(): string
    {
        foreach (self::SERVICE_NAMESPACES as $namespace) {
            $className = sprintf('TYPO3\\CMS\\%s\\Service\\UpgradeWizardsService', $namespace);
            if (class_exists($className)) {
                return $className;
            }
        }
        self::fail('No UpgradeWizardsService found.');
    }
}
