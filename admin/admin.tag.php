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

use Xmf\Module\Admin;
use Xmf\Request;
use Xoops\Helpers\Service\Url;
use Xoops\Helpers\Utility\Data;
use Xoops\Helpers\Utility\HtmlBuilder;
use Xoops\ModuleTools\Common\AdminPagination;
use XoopsModules\Tag\{
    Constants,
    Helper,
    Tag,
    TagHandler
};


require_once __DIR__ . '/admin_header.php';
require_once $GLOBALS['xoops']->path('/class/xoopsformloader.php');

$defaultLimit = (int) $GLOBALS['xoopsModuleConfig']['items_perpage'];
$limit = AdminPagination::limit('tag/admin.tag', $defaultLimit);

$moduleWorkspace->header();

/** @var XoopsModules\Tag\Helper $helper */
require_once $helper->path('include/vars.php');

/** @var Xmf\Module\Admin $adminObject */
$moduleWorkspace->navigation($adminObject, basename(__FILE__));

$modid  = Request::getStrictInt('modid', Constants::DEFAULT_ID);
$start  = Request::getStrictInt('start', Constants::BEGINNING);
$status = Request::getStrictInt('status', Constants::STATUS_ALL);

/**
 * @var XoopsModules\Tag\TagHandler  $tagHandler
 * @var XoopsModules\Tag\LinkHandler $linkHandler
 */
$tagHandler  = Helper::getInstance()->getHandler('Tag');
$linkHandler = Helper::getInstance()->getHandler('Link');

$post_tags = Request::getArray('tags', [], 'POST');
if ('POST' === Request::getMethod() && !empty($post_tags)) {
    $redirectTarget = Url::onSiteTarget(
        $helper->url('admin/admin.tag.php?' . Data::toQueryString(['modid' => $modid, 'start' => $start, 'status' => $status])),
        $helper->url('admin/admin.tag.php')
    );
    $token = Request::getString('XOOPS_TOKEN_REQUEST', '', 'POST');
    if ($token === '' || !$GLOBALS['xoopsSecurity']->check(true, $token)) {
        redirect_header($redirectTarget, Constants::REDIRECT_DELAY_MEDIUM, implode(', ', $GLOBALS['xoopsSecurity']->getErrors()));
    }
    $msg_db_updated = '';
    /** {@internal - Test using following code to reduce dB accesses }} */
    /*
    $postTagIdArray = array_keys($post_tags);
    $postTagIdArray = array_map('intval', $postTagIdArray);
    $postTagIdArray = array_unique($postTagIdArray);
    $criteria = new \Criteria('tag_id', $postTagIdArray, 'IN');
    $tagObjArray = $tagHandler->getAll($criteria);
    foreach ($post_tags as $tagId => $postTagStatus) {
        if ($tagObjArray[$tagId]->isNew() || !$tagObjArray[$tagId]->getVar('tag_id')) {
            continue;
        }
        if ($postTagStatus < Constants::STATUS_ACTIVE) {
            $tagHandler->delete($tagObjArray[$tagId]);
        } elseif ($postTagStatus != $tagObjArray[$tagId]->getVar('tag_status')) {
            $tagObjArray[$tagId]->setVar('tag_status', $postTagStatus);
            $tagHandler->insert($tagObjArray[$tagId]);
            $msg_db_updated = _AM_TAG_DB_UPDATED;
        }
    }
    */
    foreach ($post_tags as $tag => $tag_status) {
        /** @var Tag $tagObj */
        $tagObj = $tagHandler->get((int) $tag);
        if (!($tagObj instanceof Tag) || !$tagObj->getVar('tag_id')) {
            continue;
        }
        $tagStatus = (int) $tag_status;
        if ($tagStatus < Constants::STATUS_ACTIVE) {
            $tagHandler->delete($tagObj);
        } elseif ($tagStatus != (int) $tagObj->getVar('tag_status')) {
            $tagObj->setVar('tag_status', $tagStatus);
            $tagHandler->insert($tagObj);
            $msg_db_updated = _AM_TAG_DB_UPDATED;
        }
    }
    redirect_header($redirectTarget, Constants::REDIRECT_DELAY_MEDIUM, $msg_db_updated);
}

$counts_module = [];

if ($moduleWorkspace->modern() && Request::getCmd('op', '', 'GET') !== 'manage' && $modid === 0 && $status === Constants::STATUS_ALL) {
    echo '<p><a class="mt-button" href="admin.tag.php?op=manage">' . htmlspecialchars(_OPTIONS) . '</a></p>';
    $columns = [
        'title' => ['label' => _AM_TAG_TERM, 'field' => 'tag_term'],
        'status' => ['label' => 'Status', 'field' => 'tag_status'],
        'count' => ['label' => 'Items', 'field' => 'tag_count'],
    ];
    $moduleWorkspace->queryTable($tagHandler, new \CriteriaCompo(), 'tag_id', $columns,
        static function (\XoopsObject $tag): array {
            $id = (int) $tag->getVar('tag_id');
            $term = (string) $tag->getVar('tag_term', 'n');
            $active = (int) $tag->getVar('tag_status') === Constants::STATUS_ACTIVE;
            $next = $active ? Constants::STATUS_INACTIVE : Constants::STATUS_ACTIVE;
            return ['id' => $id, 'title' => $term, 'url' => '../view.tag.php?tag=' . rawurlencode($term),
                'cells' => ['title' => $term, 'status' => $active ? _YES : _NO, 'count' => (int) $tag->getVar('tag_count')],
                'actions' => ['toggle' => 'admin.tag.php?' . http_build_query(['tags' => [$id => $next]])],
                'actionLabels' => ['toggle' => $active ? _AM_TAG_INACTIVE : _AM_TAG_ACTIVE]];
        }, ['item' => ['toggle' => ['label' => _EDIT, 'icon' => 'toggle-on', 'post' => true]]]);
    $moduleWorkspace->footer();
    return;
}
$module_list   = [];

/** {#internal use direct SQL instead of Tag\TagHandler CRUD operations because XOOPS can't handle COUNT(DISTINCT xx) }} */
$sql    = 'SELECT tag_modid, COUNT(DISTINCT tag_id) AS count_tag' . ' FROM ' . $GLOBALS['xoopsDB']->prefix('tag_link') . ' GROUP BY tag_modid';
$result = $GLOBALS['xoopsDB']->query($sql);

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
    xoops_error($GLOBALS['xoopsDB']->error());
}

$opform = new \XoopsSimpleForm('', 'moduleform', $_SERVER['SCRIPT_NAME'], 'get', true);
//$opform = new \XoopsSimpleForm('', 'moduleform', xoops_getenv('SCRIPT_NAME'), 'post', true);
$tray       = new \XoopsFormElementTray('');
$mod_select = new \XoopsFormSelect(_SELECT, 'modid', $modid);
$mod_select->addOption('0', _ALL);
foreach ($module_list as $module => $module_name) {
    $mod_select->addOption($module, $module_name . ' (' . $counts_module[$module] . ')');
}
$tray->addElement($mod_select);
$status_select = new \XoopsFormRadio('', 'status', (string)$status);
$status_select->addOption((string)Constants::STATUS_ALL, _ALL);
$status_select->addOption((string)Constants::STATUS_ACTIVE, _AM_TAG_ACTIVE);
$status_select->addOption((string)Constants::STATUS_INACTIVE, _AM_TAG_INACTIVE);
$tray->addElement($status_select);
$tray->addElement(new \XoopsFormButton('', 'submit', _SUBMIT, 'submit'));
$opform->addElement($tray);
$opform->display();

$criteria = new \CriteriaCompo();
$criteria->setSort('a');
$criteria->order = 'ASC'; // patch for XOOPS <= 2.5.10, does not set order correctly using setOrder() method
if ($status >= Constants::STATUS_ACTIVE) {
    $criteria->add(new \Criteria('o.tag_status', (string)$status));
}
if (!empty($modid)) {
    $criteria->add(new \Criteria('l.tag_modid', (string)$modid));
}
$pager = AdminPagination::state((int) $tagHandler->getCount($criteria), $limit, $start);
$start = $pager->offset();
$criteria->setStart($start);
$criteria->setLimit($limit);
$filters = ['modid' => $modid, 'status' => $status];
$navigation = AdminPagination::links($pager, 'admin.tag.php?op=manage', $filters);
echo AdminPagination::control('admin.tag.php?op=manage', $filters, $limit, $defaultLimit), $navigation;

$tags = $tagHandler->getByLimit(0, 0, $criteria, null, false, false);

$formAction = HtmlBuilder::escape((string) ($_SERVER['SCRIPT_NAME'] ?? 'admin.tag.php'));
$form_tags  = "<form name='tags' method='post' action='{$formAction}'>\n"
             . "<table style='margin: 1px; padding: 4px;' class='outer width100 bnone bspacing1'>\n"
             . "  <thead>\n"
             . "  <tr class='txtcenter'>\n"
             . "    <th class='bg3'>"
             . _AM_TAG_TERM
             . "</th>\n"
             . "    <th class='bg3 width10'>"
             . _AM_TAG_INACTIVE
             . "</th>\n"
             . "    <th class='bg3 width10'>"
             . _AM_TAG_ACTIVE
             . "</th>\n"
             . "    <th class='bg3 width10'>"
             . _DELETE
             . "</th>\n"
             . "  </tr>\n"
             . "  </thead>\n"
             . "  <tbody>\n";
if (empty($tags)) {
    $form_tags .= "  <tr><td colspan='4'>" . _NONE . "</td></tr>\n";
} else {
    $class_tr = 'odd';
    foreach (array_keys($tags) as $key) {
        $form_tags .= "  <tr class='{$class_tr}'>\n"
                      . '    <td>'
                      . $tags[$key]['term']
                      . "</td>\n"
                      . "    <td  class='txtcenter'><input type='radio' name='tags[{$key}]' value='"
                      . Constants::STATUS_INACTIVE
                      . "'"
                      . ($tags[$key]['status'] ? ' checked' : '')
                      . "></td>\n"
                      . "    <td  class='txtcenter'><input type='radio' name='tags[{$key}]' value='"
                      . Constants::STATUS_ACTIVE
                      . "'"
                      . ($tags[$key]['status'] ? '' : ' checked')
                      . "></td>\n"
                      . "    <td  class='txtcenter'><input type='radio' name='tags[{$key}]' value='"
                      . Constants::STATUS_DELETE
                      . "'></td>\n"
                      . "  </tr>\n";
        $class_tr  = ('even' === $class_tr) ? 'odd' : 'even';
    }

    $form_tags .= "  </tbody>\n"
                  . "  <tfoot>\n"
                  . "  <tr>\n"
                  . "    <td class='txtcenter' colspan='4'>\n"
                  . "      <input type='hidden' name='status' value='{$status}'> \n"
                  . "      <input type='hidden' name='start' value='{$start}'> \n"
                  . "      <input type='hidden' name='modid' value='{$modid}'> \n"
                  . $GLOBALS['xoopsSecurity']->getTokenHTML() . "\n"
                  . "      <input type='submit' name='submit' value='"
                  . _SUBMIT
                  . "'> \n"
                  . "      <input type='reset' name='submit' value='"
                  . _CANCEL
                  . "'>\n"
                  . "    </td>\n"
                  . "  </tr>\n"
                  . "  </tfoot>\n";
}
$form_tags .= "</table>\n" . "</form>\n";

echo $form_tags, $navigation;
require_once __DIR__ . '/admin_footer.php';
