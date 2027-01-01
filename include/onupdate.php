<?php declare(strict_types=1);
/*
 * You may not change or alter any portion of this comment or credits
 * of supporting developers from this source code or any supporting source code
 * which is considered copyrighted (c) material of the original comment or credit authors.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
 */

/**
 * @copyright    2000-2026 XOOPS Project (https://xoops.org)
 * @license      GNU GPL 2.0 or later (https://www.gnu.org/licenses/gpl-2.0.html)
 * @author       XOOPS Development Team
 */

use Xmf\Database\Migrate;
use Xoops\Helpers\Utility\Filesystem;
use Xoops\ModuleTools\Common\Configurator;
use XoopsModules\Tag\{
    Helper,
    Utility
};

if ((!defined('XOOPS_ROOT_PATH')) || !($GLOBALS['xoopsUser'] instanceof \XoopsUser)
    || !$GLOBALS['xoopsUser']->isAdmin()) {
    exit('Restricted access' . PHP_EOL);
}

$moduleDirName      = \basename(\dirname(__DIR__));
$moduleDirNameUpper = \mb_strtoupper($moduleDirName);
$helper = \XoopsModules\Tag\Helper::getInstance();
$helper->loadLanguage('common');

/**
 * Prepares system prior to attempting to install module
 * @param \XoopsModule $module {@link XoopsModule}
 *
 * @return bool true if ready to install, false if not
 */
function xoops_module_pre_update_tag(\XoopsModule $module): bool
{
    require_once __DIR__ . '/moduletools_pack_runtime.php';
    $dependencyError = tag_pack_runtime_error();
    if ($dependencyError !== '') {
        $module->setErrors($dependencyError);
        return false;
    }

    /** @var Helper $helper */
    /** @var Utility $utility */
    $moduleDirName = \basename(\dirname(__DIR__));
    $helper        = Helper::getInstance();
    $utility       = new Utility();

    $xoopsSuccess = $utility::checkVerXoops($module);
    $phpSuccess   = $utility::checkVerPhp($module);

    return $xoopsSuccess && $phpSuccess;
}

/**
 * Performs tasks required during update of the module
 * @param \XoopsModule $module {@link XoopsModule}
 * @param null         $previousVersion
 *
 * @return bool true if update successful, false if not
 */
function xoops_module_update_tag(\XoopsModule $module, int|string|null $previousVersion = null): bool
{
    require_once __DIR__ . '/moduletools_pack_runtime.php';
    $dependencyError = tag_pack_runtime_error();
    if ($dependencyError !== '') {
        $module->setErrors($dependencyError);
        return false;
    }

    global $xoopsDB;
    $moduleDirName = (string) ($module->getVar('dirname') ?: \basename(\dirname(__DIR__)));

    $migrator = new Migrate($moduleDirName);
    if (!$migrator->synchronizeSchema(true)) {
        $module->setErrors('Schema migration failed: ' . $migrator->getLastError());

        return false;
    }

    /** @var Helper $helper */
    /** @var Utility $utility */
    /** @var Configurator $configurator */
    $helper       = Helper::getInstance();
    $utility      = new Utility();
    $configurator = new Configurator(\dirname(__DIR__));

    $prevStr = (string) ($previousVersion ?? '0');
    if (1 === \preg_match('/^\d{3,}$/', $prevStr)) {
        // Legacy XOOPS 2.5 integer versions like 235 -> 2.35.0
        $num     = (int) $prevStr;
        $prevStr = \sprintf('%d.%02d.0', (int) \floor($num / 100), $num % 100);
    }

    if (\version_compare($prevStr, '2.36.0', '<')) {
        $moduleRoot = $GLOBALS['xoops']->path('modules/' . $moduleDirName);

        //delete old HTML templates
        if ((is_countable($configurator->templateFolders) ? count($configurator->templateFolders) : 0) > 0) {
            foreach ($configurator->templateFolders as $folder) {
                $templateFolder = $GLOBALS['xoops']->path('modules/' . $moduleDirName . $folder);
                if (is_dir($templateFolder) && Filesystem::isWithin($templateFolder, $moduleRoot)) {
                    $templateList = array_diff(scandir($templateFolder, SCANDIR_SORT_NONE), ['..', '.']);
                    foreach ($templateList as $k => $v) {
                        $filePath = $templateFolder . $v;
                        $fileInfo = new \SplFileInfo($filePath);
                        if ('html' === $fileInfo->getExtension() && 'index.html' !== $fileInfo->getFilename()
                            && \is_file($filePath) && Filesystem::isWithin($filePath, $moduleRoot)
                        ) {
                            Filesystem::delete($filePath);
                        }
                    }
                }
            }
        }

        //  ---  DELETE OLD FILES ---------------
        if ((is_countable($configurator->oldFiles) ? count($configurator->oldFiles) : 0) > 0) {
            foreach (array_keys($configurator->oldFiles) as $i) {
                $tempFile = $GLOBALS['xoops']->path('modules/' . $moduleDirName . $configurator->oldFiles[$i]);
                if (\is_file($tempFile) && Filesystem::isWithin($tempFile, $moduleRoot)) {
                    Filesystem::delete($tempFile);
                }
            }
        }

        //  ---  DELETE OLD FOLDERS ---------------
        if ((is_countable($configurator->oldFolders) ? count($configurator->oldFolders) : 0) > 0) {
            foreach (array_keys($configurator->oldFolders) as $i) {
                $tempFolder = $GLOBALS['xoops']->path('modules/' . $moduleDirName . $configurator->oldFolders[$i]);
                if (is_dir($tempFolder) && Filesystem::isWithin($tempFolder, $moduleRoot)) {
                    Filesystem::deleteDirectory($tempFolder);
                }
            }
        }

        //  ---  CREATE FOLDERS ---------------
        if ((is_countable($configurator->uploadFolders) ? count($configurator->uploadFolders) : 0) > 0) {
            foreach (array_keys($configurator->uploadFolders) as $i) {
                $utility::createFolder($configurator->uploadFolders[$i]);
            }
        }

        //  ---  COPY blank.png FILES ---------------
        if ((is_countable($configurator->copyBlankFiles) ? count($configurator->copyBlankFiles) : 0) > 0) {
            $file = \dirname(__DIR__) . '/assets/images/blank.png';
            foreach (array_keys($configurator->copyBlankFiles) as $i) {
                $dest = $configurator->copyBlankFiles[$i] . '/blank.png';
                $utility::copyFile($file, $dest);
            }
        }

        //delete .html entries from the tpl table
        $sql = 'DELETE FROM ' . $GLOBALS['xoopsDB']->prefix('tplfile') . " WHERE `tpl_module` = '" . $module->getVar('dirname', 'n') . "' AND `tpl_file` LIKE '%.html%'";
        $GLOBALS['xoopsDB']->exec($sql);

        //delete old .html entries from the newblocks table
        $sql = 'DELETE FROM ' . $GLOBALS['xoopsDB']->prefix('newblocks') . " WHERE `mid` = '" . $module->getVar('mid') . "' AND `template` LIKE '%.html%'";
        $GLOBALS['xoopsDB']->exec($sql);

        /* Do some synchronization */
        require $GLOBALS['xoops']->path('/modules/' . $module->getVar('dirname') . '/include/functions.recon.php');
        tag_synchronization();

        /** @var \XoopsGroupPermHandler|false $grouppermHandler */
        $grouppermHandler = xoops_getHandler('groupperm');
        if ($grouppermHandler instanceof \XoopsGroupPermHandler) {
            return (bool) $grouppermHandler->deleteByModule((int) $module->getVar('mid'), 'item_read');
        }

        return false;
    }

    return true;
}
