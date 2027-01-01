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
 * Tag form element for form input
 *
 * @copyright       {@link https://xoops.org/ The XOOPS Project}
 * @license         {@link https://www.gnu.org/licenses/old-licenses/gpl-2.0.html GNU GPL 2}
 * @author          Kazumi Ono (AKA onokazu) http://www.myweb.ne.jp/, http://jp.xoops.org/
 * @author          ZySpec <zyspec@yahoo.com>
 * @since           2.33
 */

\xoops_load('XoopsFormLoader');

/**
 * A simple HTML5 type validated input field
 */
class FormValidatedInput extends \XoopsFormText
{
    /**
     * Initial type
     *
     */
    private ?string $type = null;
    /**
     * Valid HTML Type array
     *
     * @readonly
     */
    private array $htmlTypes;

    /**
     * Constructor
     *
     * @param string      $caption   Caption
     * @param string      $name      "name" attribute
     * @param int         $size      Size
     * @param int         $maxlength Maximum length of text
     * @param string      $value     Initial text
     * @param string|null $type      "type" attribute
     */
    public function __construct(string $caption, string $name, int $size, int $maxlength, string $value = '', ?string $type = null)
    {
        parent::__construct($caption, $name, $size, $maxlength, $value);

        $type ??= 'text';

        $this->htmlTypes = [
            'color',
            'date',
            'datetime',
            'datetime-local',
            'email',
            'month',
            'number',
            'range',
            'search',
            'tel',
            'text',
            'time',
            'url',
            'week',
        ];
//        $this->setCaption($caption);
//        $this->setName($name);
//        $this->_size      = (int)$size;
//        $this->_maxlength = (int)$maxlength;
//        $this->setValue($value);
        $this->setType($type);
    }

    /**
     * Get type information value
     *
     * @return string containing type
     */
    final public function getType(): string
    {
        return $this->type;
    }

    /**
     * Get HTML types supported
     *
     * @return array containing HTML type(s) supported
     */
    final public function getHtmlTypes(): array
    {
        return $this->htmlTypes;
    }

    /**
     * Set initial text value
     *
     * @param string|array $value if it's string, set value; if value is array then keys are ('type', 'min', 'max')
     * @return void
     */
    final public function setType($value = ''): void
    {
        if ('' !== $value) {
            if (\is_array($value)) {
                $value       = isset($value['type']) ? \mb_strtolower((string) $value['type']) : 'text';
                $this->type = \in_array($value, $this->htmlTypes, true) ? $value : 'text';
                if (\in_array(
                    $value['type'],
                    [
                        'number',
                        'date',
                        'range',
                    ],
                    true
                )) {
                    if (isset($value['min'])) {
                        $this->setExtra('min=' . $value['min']);
                    }
                    if (isset($value['max'])) {
                        $this->setExtra('max=' . $value['max']);
                    }
                }
            } else {
                $value       = isset($value) ? \mb_strtolower($value) : 'text';
                $this->type = \in_array($value, $this->htmlTypes, true) ? $value : 'text';
            }
        } else {
            $this->type = 'text';
        }
    }

    /**
     * Prepare HTML for output
     *
     * @return string HTML <input>
     */
    final public function render(): string
    {
        $myClasses = $this->getClass();
        $classes   = $myClasses ? " class='{$myClasses}'" : '';

        return "<input type='" . $this->type . "' name='" . $this->getName() . "' title='" . $this->getTitle() . "' id='" . $this->getName() . "' size='" . $this->getSize() . "' maxlength='" . $this->getMaxlength() . "' value='" . $this->getValue() . "'" . $classes . $this->getExtra() . '>';
    }
}
