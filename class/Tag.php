<?php declare(strict_types=1);

namespace XoopsModules\Tag;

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

/**
 * Class Tag
 */
class Tag extends \XoopsObject
{
    private int $tag_id;
    private string $tag_term;
    private int $tag_status;
    private int $tag_count;

    /**
     * Tag constructor.
     */
    public function __construct()
    {
        $this->initVar('tag_id', \XOBJ_DTYPE_INT, null, false);
        $this->initVar('tag_term', \XOBJ_DTYPE_TXTBOX, '', true);
        $this->initVar('tag_status', \XOBJ_DTYPE_INT, 0);
        $this->initVar('tag_count', \XOBJ_DTYPE_INT, 0);
    }
}
