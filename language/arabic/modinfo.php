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

define('_MI_TAG_NAME', 'الوسوم');
define('_MI_TAG_DESC', 'لإدارة الوسوم على مستوى الموقع');

define('_MI_TAG_BLOCK_CLOUD', 'سحابة الوسوم');
define('_MI_TAG_BLOCK_CLOUD_DESC', '');
define('_MI_TAG_BLOCK_TOP', 'أبرز الوسوم');
define('_MI_TAG_BLOCK_TOP_DESC', '');

define('_MI_TAG_DOURLREWRITE', 'تفعيل إعادة كتابة الروابط');
define('_MI_TAG_DOURLREWRITE_DESC', 'يتطلب تفعيل AcceptPathInfo On في Apache2');

define('_MI_TAG_ITEMSPERPAGE', 'العناصر في الصفحة');
define('_MI_TAG_ITEMSPERPAGE_DESC', '');

define('_MI_TAG_ADMENU_INDEX', 'الرئيسية');
define('_MI_TAG_ADMENU_EDIT', 'إدارة الوسوم');
define('_MI_TAG_ADMENU_EDIT_DESC', 'عرض وتحرير الوسوم');
define('_MI_TAG_ADMENU_SYNCHRONIZATION', 'مزامنة');

define('_MI_TAG_ADMIN_INDEX', 'الفهرس');
define('_MI_TAG_ADMIN_HOME', 'الرئيسية');
define('_MI_TAG_ADMIN_HOME_DESC', 'العودة إلى لوحة التحكم');
define('_MI_TAG_ADMIN_ABOUT', 'حول');
define('_MI_TAG_ADMIN_HELP_DESC', 'حول هذه الوحدة');
define('_MI_TAG_HELP_DESC', 'مساعدة الوحدة');

define('_MI_TAG_INDEX_TPL_DESC', 'الصفحة الرئيسية لوحدة الوسوم');
define('_MI_TAG_INDEX_TPL_LIST_DESC', 'قائمة الوسوم');
define('_MI_TAG_INDEX_TPL_VIEW_DESC', 'روابط وسم محدد');
define('_MI_TAG_INDEX_TPL_BAR_DESC', 'شريط الوسوم في العنصر');

define('_MI_TAG_BLOCK_CUMULUS', 'سحابة الوسوم المتحركة');
define('_MI_TAG_BLOCK_CUMULUS_DESC', 'عرض الوسوم في سحابة متحركة');
define('_MI_TAG_LIMITPERLIST', 'الحد الأقصى للعناصر في القائمة');
define('_MI_TAG_LIMITPERLIST_DESC', '');
define('_MI_TAG_LIMITPERCLOUD', 'الحد الأقصى للعناصر في السحابة');
define('_MI_TAG_LIMITPERCLOUD_DESC', '');
define('_MI_TAG_VIEW_SEARCH', 'بحث');

define('_MI_TAG_INDEX_TPL_DESK_DESC', 'روابط الوسوم المخصصة');
define('_MI_TAG_ADMENU_MIGRATE', 'ترحيل');

define('_MI_TAG_DIRNAME', basename(dirname(__DIR__, 2)));
define('_MI_TAG_HELP_HEADER', __DIR__ . '/../english/help/helpheader.tpl');
define('_MI_TAG_BACK_2_ADMIN', 'العودة إلى إدارة ');
define('_MI_TAG_OVERVIEW', 'نظرة عامة');

define('_MI_TAG_HELP_OVERVIEW', 'نظرة عامة');
define('_MI_TAG_HELP_PLUGIN_DEV', 'تطوير الإضافات');
define('_MI_TAG_HELP_ISSUES', 'المشكلات');

define('_MI_TAG_DISCLAIMER', 'إخلاء المسؤولية');
define('_MI_TAG_LICENSE', 'الترخيص');
define('_MI_TAG_SUPPORT', 'الدعم');
define('_MI_TAG_PLUGINS', 'الإضافات');
define('_MI_TAG_ISSUES', 'المشكلات');

define('_MI_TAG_BREADCRUMB_TPL_DESC', 'عرض مسار التنقل');

define('_MI_TAG_WORKSPACE_HELP', 'Help');
define('_MI_TAG_WORKSPACE_OVERVIEW', 'Overview');
define('_MI_TAG_WORKSPACE_TIPS', 'Tips');
define('_MI_TAG_WORKSPACE_DISCLAIMER', 'Disclaimer');
define('_MI_TAG_WORKSPACE_LICENSE', 'License');
define('_MI_TAG_WORKSPACE_SUPPORT', 'Support');

if (class_exists(\Xoops\ModuleTools\Admin\Workspace::class)) {
    \Xoops\ModuleTools\Admin\Workspace::loadPreferenceLanguage('tag', 'admin/workspace-tools.php');
}

define('_MI_TAG_WORKSPACE_TAGS', 'الوسوم');
define('_MI_TAG_WORKSPACE_TAGGED_ITEMS', 'العناصر الموسومة');
define('_MI_TAG_WORKSPACE_USING_TAGS', 'الوحدات التي تستخدم الوسوم');
