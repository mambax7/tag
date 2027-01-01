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

use XoopsModules\Tag\{
    Constants,
    Helper
};

if (!defined('XOOPS_ROOT_PATH')) {
    throw new \RuntimeException('Restricted access');
}

/**
 * @param array|string $queryarray
 * @param string $andor
 * @param int $limit
 * @param int $offset
 * @param int $userid
 *
 * @return array
 */
function tag_search($queryarray, string $andor, int $limit, int $offset, int $userid)
{
    $sortby = null;
    $ret   = [];
    $count = is_array($queryarray) ? count($queryarray) : 0;
    if (0 >= $count) {
        return $ret;
    }

    $fields     = ['tag_id', 'tag_term'];
    $tagHandler = Helper::getInstance()->getHandler('Tag');
    $criteria   = new \CriteriaCompo();
    $criteria->setLimit($limit);
    $criteria->setStart($offset);
    $criteria->add(new \Criteria('tag_status', (string)Constants::STATUS_ACTIVE));
    if ('exact' === $andor) {
        $criteria->add(new \Criteria('tag_term', $queryarray[0]));
        for ($i = 1; $i < $count; ++$i) {
            $criteria->add(new \Criteria('tag_term', $queryarray[$i]), $andor);
        }
    } else {
        $criteria->add(new \Criteria('tag_term', "%{$queryarray[0]}%", 'LIKE'));
        for ($i = 1; $i < $count; ++$i) {
            $criteria->add(new \Criteria('tag_term', "%{$queryarray[$i]}%", 'LIKE'), $andor);
        }
    }
    if ($sortby) {
        /** @var array $sbArray */
        $sbArray = explode(' ', $sortby);
        if (0 < count($sbArray)) {
            $criteria->setSort($sbArray[0]);
            if (isset($sbArray[1])) {
                $criteria->order = $sbArray[1]; // patch for XOOPS <= 2.5.10, does not set order correctly using setOrder() method
            }
        }
    }
    $tagObjArray = $tagHandler->getAll($criteria, $fields);

    foreach ($tagObjArray as $tagId => $tagObj) {
        $ret[] = [
            'image' => 'assets/images/tag_search.gif',
            'link'  => "view.tag.php?tag={$tagId}",
            'title' => $tagObj->getVar('tag_term'),
        ];
    }

    return $ret;
}
