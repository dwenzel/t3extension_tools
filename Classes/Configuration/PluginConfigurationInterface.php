<?php

declare(strict_types=1);

namespace DWenzel\T3extensionTools\Configuration;

use TYPO3\CMS\Extbase\Utility\ExtensionUtility;

/***************************************************************
 *  Copyright notice
 *
 *  (c) 2019 Dirk Wenzel <wenzel@cps-it.de>
 *  All rights reserved
 *
 * The GNU General Public License can be found at
 * http://www.gnu.org/copyleft/gpl.html.
 * A copy is found in the text file GPL.txt and important notices to the license
 * from the author is found in LICENSE.txt distributed with these scripts.
 * This script is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 * This copyright notice MUST APPEAR in all copies of the script!
 ***************************************************************/
interface PluginConfigurationInterface
{
    /**
     * Get the name of the plugin to register
     *
     * @return string
     */
    public function getPluginName(): string;

    /**
     * Get the type of the plugin:
     * ExtensionUtility::PLUGIN_TYPE_CONTENT_ELEMENT ('CType') or an empty
     * string, which means 'CType' as well. 'list_type' is deprecated in
     * TYPO3 13 and rejected in TYPO3 14, see PluginTypeResolver.
     * @return string
     */
    public function getPluginType(): string;

    /**
     * Get an array of controller action combinations in the
     * form:
     * [
     *   MyController::class => '<actionName>,<otherActionName>'
     * ]
     * or with a list of action names:
     * [
     *   MyController::class => ['<actionName>', '<otherActionName>']
     * ]
     * Keys are fully qualified controller class names.
     * Omit the 'Action' part from the action method names.
     * The type matches ExtensionUtility::configurePlugin().
     *
     * @return array<string, string|string[]>
     */
    public function getControllerActions(): array;

    /**
     * Get the controller actions which shall not be cached
     * in the same form as getControllerActions():
     * [
     *   MyController::class => '<actionName>,<otherActionName>'
     * ]
     * Keys are fully qualified controller class names.
     * Omit the 'Action' part from the action method names.
     *
     * @return array<string, string|string[]>
     */
    public function getNonCacheableControllerActions(): array;

    /**
     * Get the extension name in UpperCamelCase, e.g. 'MyExtension'
     *
     * @return string
     */
    public function getExtensionName(): string;
}
