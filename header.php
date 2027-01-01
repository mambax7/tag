<?php declare(strict_types=1);

require_once __DIR__ . '/preloads/autoloader.php';
/*
 You may not change or alter any portion of this comment or credits
 of supporting developers from this source code or any supporting source code
 which is considered copyrighted (c) material of the original comment or credit authors.

 This program is distributed in the hope that it will be useful,
 but WITHOUT ANY WARRANTY; without even the implied warranty of
 MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
*/

/**
 * XOOPS tag management module
 *
 * @copyright       {@link https://xoops.org/ The XOOPS Project}
 * @license         {@link https://www.gnu.org/licenses/gpl-2.0.html GNU GPL 2.0 or later}
 * @author          Taiwen Jiang <phppp@users.sourceforge.net>
 * @since           1.00
 */

use XoopsModules\Tag;

require_once \dirname(__DIR__, 2) . '/mainfile.php';
require_once __DIR__ . '/include/vars.php';
require_once __DIR__ . '/include/common.php';

$moduleDirName      = \basename(__DIR__);

/**
 * {@internal defined in ./include/common.php }}
 * @var XoopsModules\Tag\Helper $helper
 */
// Load language files
$helper->loadLanguage('main');

//$GLOBALS['xoopsOption']['xoops_module_header'] = "<link rel='stylesheet' type='text/css' href='" . $helper->url('assets/css/style.css') . "' >";
$myts = \MyTextSanitizer::getInstance();
