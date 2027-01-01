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
 * @copyright       {@link https://xoops.org/ The XOOPS Project}
 * @license         {@link https://www.gnu.org/licenses/gpl-2.0.html GNU GPL 2.0 or later}
 * @author          Mage
 * @author          Mamba
 * @since           2.31
 */

use Xmf\Module\Admin;
/** @var Admin $adminObject */

require __DIR__ . '/admin_header.php';

$moduleWorkspace->header();
$moduleWorkspace->navigation($adminObject, 'about.php');
echo \Xoops\ModuleTools\Admin\Workspace::moduleAbout($helper->getModule());
$moduleWorkspace->footer();
