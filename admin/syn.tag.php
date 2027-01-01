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
 * @author          Taiwen Jiang <phppp@users.sourceforge.net>
 * @since           1.00
 */

use Xmf\Request;
use Xoops\Helpers\Service\Url;
use Xoops\Helpers\Utility\Data;
use XoopsModules\Tag\{
    Constants,
    Helper
};
require_once __DIR__ . '/admin_header.php';
require_once $GLOBALS['xoops']->path('/class/xoopsformloader.php');
/** @var Helper $helper */
require_once $helper->path('include/vars.php');

$moduleWorkspace->header();

/** @var \Xmf\Module\Admin $adminObject */
$moduleWorkspace->navigation($adminObject, basename(__FILE__));

$modid = Request::getStrictInt('modid', Constants::DEFAULT_ID);
$start = Request::getStrictInt('start', Constants::BEGINNING);
$limit = Request::getStrictInt('limit', Constants::DEFAULT_LIMIT);

$sql           = 'SELECT tag_modid, COUNT(DISTINCT tag_id) AS count_tag' . ' FROM ' . $GLOBALS['xoopsDB']->prefix('tag_link') . ' GROUP BY tag_modid';
$counts_module = [];
$module_list   = [];
$result        = $GLOBALS['xoopsDB']->query($sql);
if ($GLOBALS['xoopsDB']->isResultSet($result)) {
    while (false !== ($myrow = $GLOBALS['xoopsDB']->fetchArray($result))) {
        $counts_module[$myrow['tag_modid']] = $myrow['count_tag'];
    }
    if (!empty($counts_module)) {
        /** @var \XoopsModuleHandler $moduleHandler */
        $moduleHandler = xoops_getHandler('module');
        $module_list   = $moduleHandler->getList(new \Criteria('mid', array_keys($counts_module), 'IN'));
    }
} else {
    \trigger_error($GLOBALS['xoopsDB']->error());
}

$opform     = new \XoopsSimpleForm('', 'moduleform', xoops_getenv('SCRIPT_NAME'), 'get', true);
$tray       = new \XoopsFormElementTray('');
$mod_select = new \XoopsFormSelect(_SELECT, 'modid', $modid);
$mod_select->addOption('-1', _AM_TAG_GLOBAL);
$mod_select->addOption('0', _AM_TAG_ALL);
foreach ($module_list as $module => $module_name) {
    $mod_select->addOption($module, $module_name . ' (' . $counts_module[$module] . ')');
}
$tray->addElement($mod_select);
$num_select = new \XoopsFormSelect(_AM_TAG_NUM, 'limit', $limit);
$num_select->addOptionArray(
    [
        0   => _ALL,
        10  => 10,
        50  => 50,
        100 => 100,
        500 => 500,
    ]
);
$tray->addElement($num_select);
$tray->addElement(new \XoopsFormButton('', 'submit', _SUBMIT, 'submit'));
$tray->addElement(new \XoopsFormHidden('start', (string)$start));
$opform->addElement($tray);
$opform->display();

if (Request::hasVar('start', 'GET')) {
    /** @var \XoopsModules\Tag\TagHandler $tagHandler */
    $tagHandler = $helper->getHandler('Tag');

    $criteria = new \CriteriaCompo();
    //    $criteria->setStart($start);
    //    $criteria->setLimit($limit);
    if ($modid > Constants::DEFAULT_ID) {
        $criteria->add(new \Criteria('l.tag_modid', (string)$modid));
    }
    $tags = $tagHandler->getByLimit($limit, $start, $criteria, null, false, false);
    //    $tags = $tagHandler->getByLimit(0, 0, $criteria, null, false, false);
    if ($tags && \is_array($tags)) {
        foreach ($tags as $tag_id => $tag) {
            $tagHandler->updateStats($tag_id, (int)((-1 == $modid) ? Constants::DEFAULT_ID : $tag['modid'] ?? 0));
        }
        $syncTarget = Url::onSiteTarget(
            $helper->url('admin/syn.tag.php?' . Data::toQueryString(['modid' => $modid, 'start' => $start + $limit, 'limit' => $limit])),
            $helper->url('admin/syn.tag.php')
        );
        redirect_header($syncTarget, Constants::REDIRECT_DELAY_MEDIUM, _AM_TAG_IN_PROCESS);
    }
    echo '<h2>' . _AM_TAG_FINISHED . "</h2>\n";
}
require_once __DIR__ . '/admin_footer.php';
