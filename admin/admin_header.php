<?php declare(strict_types=1);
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
 * @copyright       2000-2026 XOOPS Project (https://xoops.org)
 * @license         GNU GPL 2.0 or later (https://www.gnu.org/licenses/gpl-2.0.html)
 * @since           1.00
 * @author          Taiwen Jiang <phppp@users.sourceforge.net>
 * */

use Xmf\Module\Admin;
use XoopsModules\Tag\Helper;


/** @var Admin $adminObject */

require \dirname(__DIR__) . '/preloads/autoloader.php';

require \dirname(__DIR__, 3) . '/include/cp_header.php';
// require_once  \dirname(__DIR__) . '/class/constants.php';
require_once \dirname(__DIR__) . '/include/common.php';

/**
 * {@internal $helper defined in ./include/common.php }}
 */
$helper = Helper::getInstance();

$adminObject = Admin::getInstance();

// Load language files
$helper->loadLanguage('admin');
$helper->loadLanguage('modinfo');
$helper->loadLanguage('main');

require_once dirname(__DIR__) . '/include/moduletools_pack_runtime.php';
if (tag_pack_runtime_error() !== '' || !class_exists(\Xoops\ModuleTools\Admin\ModuleWorkspace::class)) {
    redirect_header(XOOPS_URL . '/admin.php', 3, 'ModuleTools 1.12.0 or later is required.');
    exit;
}
$workspaceUser = $GLOBALS['xoopsUser'] ?? null;
if (!\Xoops\ModuleTools\Admin\Workspace::canAdminister($helper->getModule(), $workspaceUser)) {
    \Xoops\ModuleTools\Common\Output::sendResponse('text/plain', status: 403);
    exit;
}
$moduleWorkspace = new \Xoops\ModuleTools\Admin\ModuleWorkspace($helper, $workspaceUser,
    (require __DIR__ . '/workspace.php')['pages']);
