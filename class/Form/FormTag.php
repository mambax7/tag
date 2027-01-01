<?php declare(strict_types=1);

namespace XoopsModules\Tag\Form;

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

use Xoops\Helpers\Utility\HtmlBuilder;
use XoopsModules\Tag\{
    Helper,
    Utility
};

\xoops_load('xoopsformtext');

/**
 * Class FormTag
 */
class FormTag extends \XoopsFormText
{
    /**
     * TagFormTag constructor.
     * @param string     $name      "name" attribute
     * @param int        $size      size of input box
     * @param int        $maxlength Maximum length of text
     * @param string|int $value     Initial text or itemid
     * @param int        $catid     category id (applicable if $value is itemid)
     */
    public function __construct($name, int $size, $maxlength, $value = '', $catid = 0)
    {
        $helper = Helper::getInstance();
        require_once $helper->path('include/vars.php');
        $helper->loadLanguage('main');

        if (!empty($value) && \is_numeric($value) && ($GLOBALS['xoopsModule'] instanceof \XoopsModule)) {
            $modid = $GLOBALS['xoopsModule']->getVar('mid');
            /** @var \XoopsModules\Tag\TagHandler $tagHandler */
            $tagHandler = $helper->getHandler('Tag');
            $tags       = $tagHandler->getByItem($value, $modid, $catid);
            if ($tags) {
                $value = HtmlBuilder::escape(\implode(', ', $tags));
            } else {
                $value = '';
            }
        }
        $caption = \_MD_TAG_TAGS;
        parent::__construct($caption, $name, $size, $maxlength, $value);
    }

    /**
     * Prepare HTML for output
     *
     * @return string HTML
     */
    final public function render(): string
    {
        $delimiters = Utility::getDelimiter();
        foreach (\array_keys($delimiters) as $key) {
            $delimiters[$key] = "<em style='font-weight: bold; color: #ff0000; font-style: normal;'>" . HtmlBuilder::escape((string) $delimiters[$key]) . '</em>';
        }
        $class  = (false !== $this->getClass()) ? "class='" . $this->getClass() . "' " : '';
        $render = "<input type='text' name='" . $this->getName() . "' id='" . $this->getName() . "' size='" . $this->getSize() . "' maxlength='" . $this->getMaxlength() . "' value='" . $this->getValue() . "' " . $class . $this->getExtra() . '>' . \_MD_TAG_TAG_DELIMITER . ': [' . \implode(
                '], [',
                $delimiters
            ) . ']';

        return $render;
    }
}

\class_alias(FormTag::class, 'TagFormTag');
\class_alias(FormTag::class, 'XoopsModules\Tag\FormTag');
