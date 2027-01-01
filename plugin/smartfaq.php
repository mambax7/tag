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

use XoopsModules\Smartfaq\FaqHandler;
use XoopsModules\Tag\Utility;

if (!defined('XOOPS_ROOT_PATH')) {
    throw new \RuntimeException('Restricted access');
}

/**
 * Get item fields:
 * title
 * smartfaq
 * time
 * link
 * uid
 * uname
 * tags
 *
 * @param mixed $items
 * @var array   $items associative array of items: [modid][catid][itemid]
 *
 */

function smartfaq_tag_iteminfo(array &$items): bool
{
    if (empty($items) || !is_array($items)) {
        return false;
    }

    $items_id = [];
    foreach (array_keys($items) as $cat_id) {
        // Some handling here to build the link upon catid
        // catid is not used in smartfaq, so just skip it
        foreach (array_keys($items[$cat_id]) as $item_id) {
            // In smartfaq, the item_id is "topic_id"
            $items_id[] = (int)$item_id;
        }
    }
    /** @var \XoopsDatabase $db */
    $db          = \XoopsDatabaseFactory::getDatabaseConnection();
    $itemHandler = new FaqHandler($db);

    $items_obj = $itemHandler->getObjects(new \Criteria('faqid', $items_id, 'IN'), true);
    $myts      = \MyTextSanitizer::getInstance();
    foreach (array_keys($items) as $cat_id) {
        foreach (array_keys($items[$cat_id]) as $item_id) {
            $item_obj = $items_obj[$item_id];
            if (is_object($item_obj)) {
                $items[$cat_id][$item_id] = [
                    'title'   => $item_obj->getVar('question'),
                    'uid'     => $item_obj->getVar('uid'),
                    'link'    => 'faq.php?faqid=' . $item_id,
                    'time'    => strtotime((string) $item_obj->getVar('datesub')),
                    'tags'    => Utility::parseTag($item_obj->getVar('tags', 'n')),
                    'content' => $myts->displayTarea($item_obj->answer(), 1, 1, 1, 1, 1),
                ];
            }
        }
    }
    unset($items_obj);

    return true;
}

/**
 * Remove orphan tag-item links
 *
 */
function smartfaq_tag_synchronization(int $mid): bool
{
    /** @var \XoopsDatabase $db */
    $db = \XoopsDatabaseFactory::getDatabaseConnection();
    $linkTable = $db->prefix('tag_link');
    $faqTable  = $db->prefix('smartfaq_faq');
    $published = \XoopsModules\Smartfaq\Constants::SF_STATUS_PUBLISHED;
    $newAnswer = \XoopsModules\Smartfaq\Constants::SF_STATUS_NEW_ANSWER;

    $sql = "DELETE FROM {$linkTable}"
           . " WHERE tag_modid = {$mid}"
           . " AND tag_itemid NOT IN (SELECT faqid FROM {$faqTable} WHERE status IN ({$published}, {$newAnswer}))";

    return false !== $db->exec($sql);
}
