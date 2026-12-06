<?php

declare(strict_types=1);

namespace DWenzel\T3extensionTools\Service;

/***************************************************************
 *  Copyright notice
 *
 *  (c) 2026 Dirk Wenzel <wenzel@cps-it.de>
 *  All rights reserved
 *
 * The GNU General Public License can be found at
 * http://www.gnu.org/copyleft/gpl.html.
 * This script is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 * This copyright notice MUST APPEAR in all copies of the script!
 ***************************************************************/

use DWenzel\T3extensionTools\Configuration\PluginRegistrationInterface;
use TYPO3\CMS\Core\Information\Typo3Version;
use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;
use TYPO3\CMS\Extbase\Utility\ExtensionUtility;

/**
 * Registers a plugin as content type in TCA, including its FlexForm.
 * Used for plugins defined by PHP classes and by YAML files.
 * Must be called from Configuration/TCA/Overrides.
 */
class PluginRegistrar
{
    public const DEFAULT_ICON = 'content-plugin';
    public const DEFAULT_GROUP = 'plugins';
    public const FLEX_FORM_TAB = '--div--;Configuration,pi_flexform,';

    /**
     * Warning logged by the callers if the FlexForm is ignored,
     * %s: the plugin (class or file)
     */
    public const MESSAGE_FLEX_FORM_IGNORED = 'FlexForm of %s is ignored. FlexForms need content element (CType) plugins, the plugin type is "list_type".';

    /**
     * Plugin subtype "list_type", deprecated in TYPO3 13, removed in TYPO3 14
     */
    protected const PLUGIN_TYPE_LIST = 'list_type';

    /**
     * Not promoted and nullable: subclasses with their own constructor
     * which do not call parent::__construct() keep working.
     */
    private ?Typo3Version $typo3Version = null;

    public function __construct(?Typo3Version $typo3Version = null)
    {
        $this->typo3Version = $typo3Version;
    }

    /**
     * TYPO3 13: the FlexForm of a "list_type" plugin is not registered, as
     * TYPO3 would not show it (see ignoresFlexForm()). The plugin itself is
     * registered. The callers log a warning. Subclasses overriding
     * register() should respect ignoresFlexForm().
     *
     * @return string The plugin signature (CType value)
     */
    public function register(PluginRegistrationInterface $plugin): string
    {
        $flexForm = $this->ignoresFlexForm($plugin) ? '' : $plugin->getFlexForm();
        $arguments = [
            $plugin->getExtensionName(),
            $plugin->getPluginName(),
            $plugin->getPluginTitle(),
            $plugin->getPluginIcon() ?: self::DEFAULT_ICON,
            $plugin->getPluginGroup() ?: self::DEFAULT_GROUP,
            $plugin->getPluginDescription(),
        ];

        if ($this->isFlexFormHandledByCore()) {
            // TYPO3 14+: registerPlugin() adds the data structure and the FlexForm tab
            return ExtensionUtility::registerPlugin(...[...$arguments, $flexForm]);
        }

        $signature = ExtensionUtility::registerPlugin(...$arguments);
        if ($flexForm !== '') {
            ExtensionManagementUtility::addToAllTCAtypes('tt_content', self::FLEX_FORM_TAB, $signature, 'after:subheader');
            ExtensionManagementUtility::addPiFlexFormValue('*', $flexForm, $signature);
        }

        return $signature;
    }

    /**
     * TYPO3 13 shows a FlexForm only for the record type the registration
     * adds it to, which is the CType of a content element plugin. A
     * "list_type" plugin uses the record type "list", so its FlexForm would
     * not be shown. There is no registration path for the deprecated type:
     * FlexForms need content element (CType) plugins.
     * TYPO3 14 does not support "list_type" plugins at all.
     */
    public function ignoresFlexForm(PluginRegistrationInterface $plugin): bool
    {
        return !$this->isFlexFormHandledByCore()
            && $plugin->getPluginType() === self::PLUGIN_TYPE_LIST
            && $plugin->getFlexForm() !== '';
    }

    protected function isFlexFormHandledByCore(): bool
    {
        return ($this->typo3Version ?? new Typo3Version())->getMajorVersion() >= 14;
    }
}
