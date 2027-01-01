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
use Xoops\Helpers\Utility\Data;
use Xoops\Helpers\Utility\HtmlBuilder;
use Xoops\Helpers\Utility\Pagination;
use Xoops\ModuleTools\Common\Breadcrumb;
use XoopsModules\Tag\{
    Constants,
    Helper,
    Utility
};

require_once __DIR__ . '/header.php';

/** @var XoopsModules\Tag\Helper $helper */
$helper->loadLanguage('main');

if (Utility::parseArgs($args, $args_string)) {
    $args['modid'] = !empty($args['modid']) ? $args['modid'] : Constants::DEFAULT_ID;
    $args['catid'] = !empty($args['catid']) ? $args['catid'] : Constants::DEFAULT_ID;
    $args['start'] = !empty($args['start']) ? $args['start'] : Constants::BEGINNING;
}

$modid = Request::getStrictInt('modid', (int) ($args['modid'] ?? Constants::DEFAULT_ID), 'GET');
$catid = Request::getStrictInt('catid', (int) ($args['catid'] ?? Constants::DEFAULT_ID), 'GET');
$start = Request::getStrictInt('start', (int) ($args['start'] ?? Constants::BEGINNING), 'GET');

if (empty($modid) && ($GLOBALS['xoopsModule'] instanceof \XoopsModule)
    && ('tag' !== $GLOBALS['xoopsModule']->getVar('dirname'))) {
    $modid = $GLOBALS['xoopsModule']->getVar('mid');
}

$tag_config = Utility::loadConfig();

//@todo figure out where $tag_desc comes from
if (!empty($tag_desc)) {
    $page_title = $tag_desc;
} else {
    $module_name = ('tag' === $GLOBALS['xoopsModule']->getVar('dirname')) ? $GLOBALS['xoopsConfig']['sitename'] : $GLOBALS['xoopsModule']->getVar('name');
    $page_title  = sprintf(_MD_TAG_TAGLIST, mb_convert_case((string) $module_name, MB_CASE_TITLE, 'UTF-8'));
}

$module_name = $helper->getModule()->getVar('name');
$page_title  = Xmf\FilterInput::clean($page_title, 'string'); // clean unwanted tags, etc.
$breadcrumb  = new Breadcrumb();
$breadcrumb->addLink(mb_convert_case((string) $module_name, MB_CASE_TITLE, 'UTF-8'), $helper->url());
$breadcrumb->addLink($page_title);

$GLOBALS['xoopsOption']['template_main'] = 'tag_list.tpl';
require_once XOOPS_ROOT_PATH . '/header.php';
$GLOBALS['xoTheme']->addStylesheet('browse.php?modules/' . $moduleDirName . '/assets/css/style.css');
$GLOBALS['xoopsOption']['xoops_pagetitle'] = $page_title;

$mode_display = empty($mode_display) ? Request::getCmd('mode', null, 'GET') : $mode_display;
switch (mb_strtolower($mode_display ?? '')) {
    case 'list':
        $mode_display = 'list';
        $limit        = (0 === (int)$tag_config['limit_tag_list']) ? 10 : (int)$tag_config['limit_tag_list'];
        break;
    case 'cloud':
    default:
        $mode_display = 'cloud';
        $limit        = (0 === (int)$tag_config['limit_cloud_list']) ? 100 : (int)$tag_config['limit_cloud_list'];
        break;
}
/** @var \XoopsModules\Tag\TagHandler $tagHandler */
$tagHandler = Helper::getInstance()->getHandler('Tag'); // xoops_getModuleHandler('tag', 'tag');
Utility::defineUrlDelimiter();

$criteria = new \CriteriaCompo();
$criteria->setSort('count');
$criteria->order = 'DESC'; // direct set of order because XOOPS 2.5x won't allow anything other than 'ASC' to be set using setOrder() method
$criteria->add(new \Criteria('o.tag_status', (string)Constants::STATUS_ACTIVE));
if (!empty($modid)) {
    $criteria->add(new \Criteria('l.tag_modid', (string)$modid));
    if ($catid >= 0) {
        $criteria->add(new \Criteria('l.tag_catid', (string)$catid));
    }
}
$tags_array      = $tagHandler->getByLimit($limit, $start, $criteria, null, false, false);
$tags_data_array = $tagHandler->getTagData($tags_array, (int)$tag_config['font_max'], $tag_config['font_min']);

$page_nav       = '';
$tag_pagination = null;
$tag_more_url   = '';
if (!empty($start) || count($tags_data_array) >= $limit) {
    $queryParams = ['catid' => $catid, 'mode' => $mode_display];
    if (!empty($modid)) {
        $queryParams['modid'] = $modid;
    }
    if ('list' === \mb_strtolower($mode_display)) {
        $count_tag      = (int) $tagHandler->getCount($criteria); // modid, catid
        $pages          = Pagination::fromOffset($count_tag, $limit, $start);
        $queryString    = Data::toQueryString($queryParams);
        $tag_pagination = [
            'total'      => $pages->total(),
            'limit'      => $pages->limit(),
            'start'      => $pages->offset(),
            'urlPattern' => $helper->url('list.tag.php?' . $queryString . '&start={start}'),
        ];
    } else {
        $tag_more_url = $helper->url('list.tag.php?' . Data::toQueryString($queryParams));
        $page_nav     = '<a href="' . HtmlBuilder::escape($tag_more_url) . '">' . _MORE . "</a>\n";
    }
}

$xoopsTpl->assign(
    [
        'module_name'    => $GLOBALS['xoopsModule']->getVar('name'),
        'lang_jumpto'    => _MD_TAG_JUMPTO,
        'tag_page_title' => $page_title,
        'tag_breadcrumb' => $breadcrumb->render(),
        'pagenav'        => $page_nav,
        'tag_pagination' => $tag_pagination,
        'tag_more_url'   => $tag_more_url,
        // Loading module metadata, NOT THE RIGHT WAY DOING IT
        //'xoops_pagetitle' => $GLOBALS['xoopsOption']['xoops_pagetitle'],
        //'xoops_module_header' => $GLOBALS['xoopsOption']['xoops_module_header'],
        //'xoops_meta_description' => $GLOBALS['xoopsOption']['xoops_pagetitle']
    ]
);
//@todo determine why using assign_by_ref here?
$xoopsTpl->assign('tags', $tags_data_array);

require_once __DIR__ . '/footer.php';
