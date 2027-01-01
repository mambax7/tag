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
 * @copyright       Gregory Mage (Aka Mage)
 * @license         {@link https://www.gnu.org/licenses/gpl-2.0.html GNU GPL 2.0 or later}
 * @author          Gregory Mage (Aka Mage)
 * @since           1.00
 */

use XoopsModules\Tag\Helper;

if (!defined('XOOPS_ROOT_PATH')) {
    throw new \RuntimeException('Restricted access');
}

/**
 * @param array $items
 *
 * @return bool
 */
function xfaq_tag_iteminfo(array &$items): bool
{
    if (empty($items)) {
        return false;
    }

    $items_id = [];
    foreach (array_keys($items) as $cat_id) {
        foreach (array_keys($items[$cat_id]) as $item_id) {
            $items_id[] = (int)$item_id;
        }
    }

    /** @var \XoopsDatabase $db */
    $db = \XoopsDatabaseFactory::getDatabase();
    /** @var \XoopsModules\Xfaq\FaqHandler $itemHandler */
    $itemHandler = Helper::getInstance()->getHandler('Faq');

    $items_obj = $itemHandler->getObjects(new \Criteria('faq_id', $items_id, 'IN'), true);

    foreach (array_keys($items) as $cat_id) {
        foreach (array_keys($items[$cat_id]) as $item_id) {
            if (isset($items_obj[$item_id])) {
                $item_obj                 = $items_obj[$item_id];
                $items[$cat_id][$item_id] = [
                    'title'   => $item_obj->getVar('faq_question'),
                    'uid'     => $item_obj->getVar('faq_submitter'),
                    'link'    => "faq.php?faq_id={$item_id}",
                    'time'    => $item_obj->getVar('faq_date_created'),
                    'tags'    => '',
                    'content' => '',
                ];
            }
        }
    }
    unset($items_obj);

    return true;
}

/**
 * @param int $mid
 * @return void
 */
function xfaq_tag_synchronization(int $mid): void
{
    // Optional
}
