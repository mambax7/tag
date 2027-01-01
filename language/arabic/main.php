<?php declare(strict_types=1);
/*
 * You may not change or alter any portion of this comment or credits
 * of supporting developers from this source code or any supporting source code
 * which is considered copyrighted (c) material of the original comment or credit authors.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
 */

if (!defined('XOOPS_ROOT_PATH')) {
    throw new \RuntimeException('Restricted access');
}

define('_MD_TAG_TAGS', 'الوسوم');
define('_MD_TAG_TAG_ON', 'البحث عن الوسوم في');
define('_MD_TAG_TAGVIEW', 'عناصر الوسم <strong>%1$s</strong> في %2$s');
define('_MD_TAG_TAGLIST', 'قائمة وسوم <strong>%s</strong>');
define('_MD_TAG_JUMPTO', 'الانتقال إلى');
define('_MD_TAG_TAG_DELIMITER', 'الفواصل الصالحة لتعدد الوسوم هي');
define('_MD_TAG_INVALID', 'استعلام غير صالح');

$GLOBALS['_MD_TAG_ADDONS'] = [
    'google'   => [
        'title' => 'Google',
        'link'  => 'https://www.google.com/search?q=%s',
    ],
    'techno'   => [
        'title' => 'Technorati',
        'link'  => 'https://technorati.com/search/index.php?q=%s&context=search',
    ],
    'flickr'   => [
        'title' => 'Flickr',
        'link'  => 'https://www.flickr.com/photos/tags/%s/',
    ],
    'unsplash' => [
        'title' => 'Unsplash',
        'link'  => 'https://unsplash.com/s/photos/%s/',
    ],
    'pixabay'  => [
        'title'    => 'Pixabay',
        'link'     => 'https://pixabay.com/images/search/%s/',
        'function' => 'urlencode',
    ],
];
