<?php

// No strict types: consuming packages may omit the declaration.

/*
 * This file is part of the "t3extension_tools" extension for TYPO3 CMS.
 *
 * It is free software; you can redistribute it and/or modify it under
 * the terms of the GNU General Public License, either version 2
 * of the License, or any later version (GPL-2.0-or-later).
 */

namespace DWenzel\T3extensionTools\Tests\Unit\Fixtures\NonStrict;

use DWenzel\T3extensionTools\Command\DeleteLogs;

/**
 * Overrides the start message of DeleteLogs with an int.
 */
class IntMessageDeleteLogs extends DeleteLogs
{
    public const MESSAGE_STARTING = 6705;
}
