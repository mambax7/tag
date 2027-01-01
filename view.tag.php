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

use Xmf\Request;
use Xoops\Helpers\Utility\Data;
use Xoops\Helpers\Utility\HtmlBuilder;
use Xoops\Helpers\Utility\Pagination;
use Xoops\ModuleTools\Common\Breadcrumb;
use XoopsModules\Tag\{
    Constants,
    Tagbar,
    TagHandler,
    Utility
};

require_once __DIR__ . '/header.php';

//@todo refactor this code - it "works" but it's not right. Look at previous revs using $args_num to see what it's suppose to do
if (Utility::parseArgs($args, $args_string)) {
    $firstArg      = $args_string[0] ?? null;
    $args['tag']   = !empty($args['tag']) ? $args['tag'] : ((null !== $firstArg && is_numeric($firstArg)) ? $firstArg : Constants::DEFAULT_ID);
    $args['term']  = !empty($args['term']) ? $args['term'] : (!empty($firstArg) ? $firstArg : null);
    $args['modid'] = !empty($args['modid']) ? $args['modid'] : Constants::DEFAULT_ID;
    $args['catid'] = !empty($args['catid']) ? $args['catid'] : Constants::DEFAULT_ID;
    $args['start'] = !empty($args['start']) ? $args['start'] : Constants::BEGINNING;
}
$tagRaw   = Request::getString('term', '', 'GET');
$tagid    = ('' !== Request::getString('tag', '', 'GET')) ? Request::getStrictInt('tag', Constants::DEFAULT_ID, 'GET') : (int) ($args['tag'] ?? Constants::DEFAULT_ID);
$tag_term = ('' !== $tagRaw) ? $tagRaw : ($args['term'] ?? null);
$modid    = ('' !== Request::getString('modid', '', 'GET')) ? Request::getStrictInt('modid', Constants::DEFAULT_ID, 'GET') : (int) ($args['modid'] ?? Constants::DEFAULT_ID);
$catid    = ('' !== Request::getString('catid', '', 'GET')) ? Request::getStrictInt('catid', Constants::DEFAULT_ID, 'GET') : (int) ($args['catid'] ?? Constants::DEFAULT_ID);
$start    = ('' !== Request::getString('start', '', 'GET')) ? Request::getStrictInt('start', Constants::BEGINNING, 'GET') : (int) ($args['start'] ?? Constants::BEGINNING);

if (empty($modid) && ($GLOBALS['xoopsModule'] instanceof \XoopsModule)
    && 'tag' !== $GLOBALS['xoopsModule']->getVar('dirname', 'n')) {
    $modid = $GLOBALS['xoopsModule']->getVar('mid');
}

/** @var TagHandler $tagHandler */
$tagHandler = $helper->getHandler('Tag');

if (!empty($tagid)) { // have a tag_id, so check to see if it yields a valid Tag object
    if ((!$tagObj = $tagHandler->get((int)$tagid)) || $tagObj->isNew()) {
        $helper->redirect('index.php', Constants::REDIRECT_DELAY_MEDIUM, _MD_TAG_INVALID);
    }
    $tag_term = $tagObj->getVar('tag_term', 'n');
} elseif (!empty($tag_term)) {
    if (!$tags_obj = $tagHandler->getObjects(new \Criteria('tag_term', $GLOBALS['xoopsDB']->escape(trim((string) $tag_term))))) {
        $helper->redirect('index.php', Constants::REDIRECT_DELAY_MEDIUM, _MD_TAG_INVALID);
    }
    $tagObj = $tags_obj[0];
    $tagid  = $tagObj->getVar('tag_id');
} else {
    $helper->redirect('index.php', Constants::REDIRECT_DELAY_MEDIUM, _MD_TAG_INVALID);
}
// made it here, so now we have a valid $tagid and $tag_term
$tag_term = mb_convert_case((string) $tag_term, MB_CASE_TITLE, 'UTF-8');

// @todo: where does $tag_desc come from? - looks like it will always be empty
if (!empty($tag_desc)) {
    $page_title = $tag_desc;
} else {
    $module_name = ('tag' === $GLOBALS['xoopsModule']->getVar('dirname', 'n')) ? $GLOBALS['xoopsConfig']['sitename'] : $GLOBALS['xoopsModule']->getVar('name', 'n');
    $module_name = mb_convert_case((string) $module_name, MB_CASE_TITLE, 'UTF-8');
    $page_title  = sprintf(_MD_TAG_TAGVIEW, HtmlBuilder::escape((string) $tag_term), $module_name);
}
$GLOBALS['xoopsOption']['template_main']   = 'tag_view.tpl';
$GLOBALS['xoopsOption']['xoops_pagetitle'] = strip_tags($page_title);

require_once XOOPS_ROOT_PATH . '/header.php';
$GLOBALS['xoTheme']->addStylesheet("browse.php?modules/{$moduleDirName}/assets/css/style.css");

$tag_config = Utility::loadConfig();
Utility::defineUrlDelimiter();

$limit = empty($tag_config['items_perpage']) ? Constants::DEFAULT_LIMIT : $tag_config['items_perpage'];

$criteria = new \CriteriaCompo(new \Criteria('o.tag_id', (string)$tagid));
$criteria->setSort('time');
$criteria->order = 'DESC'; // set order directly, XOOPS 2.5x does not set order correctly using Criteria::setOrder() method
$criteria->setStart($start);
$criteria->setLimit($limit);
if (!empty($modid)) {
    $criteria->add(new \Criteria('o.tag_modid', (string)$modid));
    if ($catid >= Constants::DEFAULT_ID) {
        $criteria->add(new \Criteria('o.tag_catid', (string)$catid));
    }
}

$items_array       = $tagHandler->getItems($criteria);
$module_item_array = [];
$module_obj_array  = [];
if (0 < count($items_array)) {
    foreach ($items_array as $this_item) {
        $module_item_array[$this_item['modid']][$this_item['catid']][$this_item['itemid']] = [];
    }

    /** @var \XoopsModuleHandler $moduleHandler */
    $moduleHandler    = xoops_getHandler('module');
    $module_obj_array = $moduleHandler->getObjects(new \Criteria('mid', array_keys($module_item_array), 'IN'), true);
    foreach ($module_obj_array as $mid => $moduleObj) {
        $dirname = $moduleObj->getVar('dirname', 'n');
        //$dirname = $module_obj_array[$mid]->getVar('dirname', 'n');
        if (file_exists($GLOBALS['xoops']->path("modules/{$dirname}/class/plugins/plugin.tag.php"))) {
            require_once $GLOBALS['xoops']->path("modules/{$dirname}/class/plugins/plugin.tag.php");
        } elseif (file_exists($GLOBALS['xoops']->path("modules/{$dirname}/include/plugin.tag.php"))) {
            require_once $GLOBALS['xoops']->path("modules/{$dirname}/include/plugin.tag.php");
        } elseif (file_exists($GLOBALS['xoops']->path("modules/tag/plugin/{$dirname}.php"))) {
            require_once $GLOBALS['xoops']->path("modules/tag/plugin/{$dirname}.php");
        } else {
            continue;
        }

        $func_tag = "{$dirname}_tag_iteminfo";
        if (function_exists($func_tag)) {
            // Return related item infomation: title, content, time, uid, all tags
            $res = $func_tag($module_item_array[$mid]);
        }
    }
}

$items_data = [];
$uids       = [];
$tagbar = new Tagbar();
foreach ($items_array as $key => $myItem) {
    /**
     * Get item fields:
     * title
     * content
     * time
     * uid
     * tags
     */
    $item = $module_item_array[$myItem['modid']][$myItem['catid']][$myItem['itemid']] ?? null;
    if (!$item) {
        continue;
    }
    $item['module']    = $module_obj_array[$myItem['modid']]->getVar('name');
    $item['dirname']   = $module_obj_array[$myItem['modid']]->getVar('dirname', 'n');
    $time              = empty($item['time']) ? $myItem['time'] : $item['time'];
    $item['timestamp'] = $time; //needed for sorting
    $item['time']      = formatTimestamp($time, 's');
    $item['tags']      = $tagbar->getTagbar($item['tags']);
    $items_data[]      = $item;
    // @todo: fix this to use xoops user id, if present otherwise to 1st admin
    $uids[$item['uid']] = 1;
}
unset($item);

// sorting of the array by timestamp (the newest item on top)
$timestamp  = array_column($items_data, 'timestamp');
// Sort the data with timestamp descending
// Add $items_data as the last parameter, to sort by the common key
array_multisort($timestamp, SORT_DESC, $items_data);


xoops_load('XoopsUserUtility');
$users = \XoopsUserUtility::getUnameFromIds(array_keys($uids));

foreach ($items_data as $key => $item) {
    $items_data[$key]['uname'] = $users[$item['uid']] ?? '';
}

$tag_pagination = null;
$pagenav        = '';
if (!empty($start) || count($items_data) >= $limit) {
    $count_item     = (int) $tagHandler->getItemCount($tagid, $modid, $catid); // Tag, modid, catid
    $pages          = Pagination::fromOffset($count_item, $limit, $start);
    $queryParams    = ['tag' => $tagid, 'catid' => $catid];
    if (!empty($modid)) {
        $queryParams['modid'] = $modid;
    }
    $queryString    = Data::toQueryString($queryParams);
    $tag_pagination = [
        'total'      => $pages->total(),
        'limit'      => $pages->limit(),
        'start'      => $pages->offset(),
        'urlPattern' => $helper->url('view.tag.php?' . $queryString . '&start={start}'),
    ];
}

//add-ons to tag externally (e.g. Google, Flickr)
$tag_addon = [];
if (!empty($GLOBALS['_MD_TAG_ADDONS'])) {
    $tag_addon['title'] = _MD_TAG_TAG_ON;
    foreach ($GLOBALS['_MD_TAG_ADDONS'] as $key => $_tag) {
        $_term                 = (empty($_tag['function']) || !function_exists($_tag['function'])) ? $tag_term : $_tag['function']($tag_term);
        $addonTitle            = HtmlBuilder::escape((string) ($_tag['title'] ?? ''));
        $addonTarget           = HtmlBuilder::escape((string) $key);
        $addonHref             = HtmlBuilder::escape(sprintf((string) $_tag['link'], urlencode((string) $_term)));
        $tag_addon['addons'][] = "<a href='{$addonHref}' target='{$addonTarget}' title='{$addonTitle}'>{$addonTitle}</a>";
    }
}

// Breadcrumb
$breadcrumb = new Breadcrumb();
$breadcrumb->addLink($helper->getModule()->getVar('name'), $helper->url());
$breadcrumb->addLink(_MD_TAG_TAGS, $helper->url('list.tag.php'));
$breadcrumb->addLink(HtmlBuilder::escape((string) $tag_term));

$xoopsTpl->assign(
    [
        'module_name'            => $GLOBALS['xoopsModule']->getVar('name'),
        'tag_id'                 => $tagid,
        'tag_term'               => urlencode($tag_term),
        'tag_title'              => HtmlBuilder::escape((string) $tag_term),
        'tag_page_title'         => $page_title,
        'tag_breadcrumb'         => $breadcrumb->render(),
        // Loading module metadata, NOT THE RIGHT WAY DOING IT
        'xoops_pagetitle'        => $GLOBALS['xoopsOption']['xoops_pagetitle'],
        //'xoops_module_header'    => $GLOBALS['xoopsOption']['xoops_module_header'],
        'xoops_meta_description' => $GLOBALS['xoopsOption']['xoops_pagetitle'],
    ]
);
//@todo do these need to be assign by ref?
$xoopsTpl->assign('tag_addon', $tag_addon);
$xoopsTpl->assign('tag_articles', $items_data);
$xoopsTpl->assign('pagenav', $pagenav);
$xoopsTpl->assign('tag_pagination', $tag_pagination);

require_once __DIR__ . '/footer.php';
