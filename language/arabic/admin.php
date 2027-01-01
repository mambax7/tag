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

define('_AM_TAG_TERM', 'الوسم');

define('_AM_TAG_STATS', 'معلومات إحصائية');
define('_AM_TAG_COUNT_TAG', 'عدد الوسوم: %s');
define('_AM_TAG_COUNT_ITEM', 'عدد العناصر: %s');
define('_AM_TAG_COUNT_MODULE', 'الوحدة:');
define('_AM_TAG_COUNT_MODULE_TITLE', 'عدد الوسوم / عدد العناصر');

define('_AM_TAG_EDIT', 'إدارة الوسوم');
define('_AM_TAG_SYNCHRONIZATION', 'مزامنة');

define('_AM_TAG_ACTIVE', 'نشط');
define('_AM_TAG_INACTIVE', 'غير نشط');
define('_AM_TAG_GLOBAL', 'عام');
define('_AM_TAG_ALL', 'جميع الوحدات');
define('_AM_TAG_NUM', 'العدد في كل دفعة');
define('_AM_TAG_IN_PROCESS', 'جاري مزامنة البيانات، يرجى الانتظار ...');
define('_AM_TAG_FINISHED', 'اكتملت مزامنة البيانات.');

define('_AM_TAG_INDEX_TPL_DESC', 'الصفحة الرئيسية لوحدة الوسوم');
define('_AM_TAG_INDEX_TPL_LIST_DESC', 'قائمة الوسوم');
define('_AM_TAG_INDEX_TPL_VIEW_DESC', 'روابط وسم محدد');
define('_AM_TAG_INDEX_TPL_BAR_DESC', 'قائمة الوسوم في العنصر');
define('_AM_TAG_INDEX_ADMINTPL_ABOUT_DESC', '');
define('_AM_TAG_INDEX_ADMINTPL_HELP_DESC', '');

define('_AM_TAG_MAINTAINED_BY', 'تتم صيانة وحدة الوسوم بواسطة');
define('_AM_TAG_MAINTAINED_TITLE', 'زيارة مجتمع XOOPS');
define('_AM_TAG_MAINTAINED_TEXT', 'مجتمع XOOPS');

define('_AM_TAG_ABOUT_RELEASEDATE', 'تاريخ الإصدار: ');
define('_AM_TAG_ABOUT_UPDATEDATE', 'تاريخ التحديث: ');
define('_AM_TAG_ABOUT_AUTHOR', 'المؤلف: ');
define('_AM_TAG_ABOUT_CREDITS', 'المساهمون: ');
define('_AM_TAG_ABOUT_LICENSE', 'الترخيص: ');
define('_AM_TAG_ABOUT_MODULE_STATUS', 'الحالة: ');
define('_AM_TAG_ABOUT_WEBSITE', 'الموقع: ');
define('_AM_TAG_ABOUT_AUTHOR_NAME', 'اسم المؤلف: ');
define('_AM_TAG_ABOUT_CHANGELOG', 'سجل التغييرات');
define('_AM_TAG_ABOUT_MODULE_INFO', 'معلومات الوحدة');
define('_AM_TAG_ABOUT_AUTHOR_INFO', 'معلومات المؤلف');
define('_AM_TAG_ABOUT_DESCRIPTION', 'الوصف: ');

define('_AM_TAG_ADMIN_FOOTER', "<div class='right smallsmall italic pad5'><b>%s</b> تتم صيانتها بواسطة <a class='tooltip' rel='external' href='https://xoops.org/' title='زيارة مجتمع XOOPS'>مجتمع XOOPS</a></div>");
define('_AM_TAG_FOOTER', "<div class='center smallsmall italic pad5'>وحدة الوسوم تتم صيانتها بواسطة <a class='tooltip' rel='external' href='https://xoops.org/' title='زيارة مجتمع XOOPS'>مجتمع XOOPS</a></div>");

define('_AM_TAG_DB_UPDATED', 'تم تحديث قاعدة البيانات بنجاح');

define('_AM_TAG_UPGRADEFAILED0', "فشل التحديث - تعذرت إعادة تسمية الحقل '%s'");
define('_AM_TAG_UPGRADEFAILED1', 'فشل التحديث - تعذرت إضافة حقول جديدة');
define('_AM_TAG_UPGRADEFAILED2', "فشل التحديث - تعذرت إعادة تسمية الجدول '%s'");
define('_AM_TAG_ERROR_COLUMN', 'تعذر إنشاء العمود في قاعدة البيانات: %s');
define('_AM_TAG_ERROR_BAD_XOOPS', 'تتطلب هذه الوحدة XOOPS %s+ (المثبت حالياً %s)');
define('_AM_TAG_ERROR_BAD_PHP', 'تتطلب هذه الوحدة إصدار PHP %s+ (المثبت حالياً %s)');
define('_AM_TAG_ERROR_TAG_REMOVAL', 'تعذرت إزالة الوسوم من وحدة الوسوم');

define('_AM_TAG_ISSUES_ERR_UNKNOWN', 'خطأ غير معروف');
define('_AM_TAG_ISSUES_ERR_STATUS', 'حالة غير معروفة');
define('_AM_TAG_ISSUES_NONE', 'لا توجد مشكلات مفتوحة حالياً.');
define('_AM_TAG_ISSUES_NOTE', 'ملاحظة: * يشير إلى طلب سحب على GitHub');
define('_AM_TAG_ISSUES_OPEN', 'المشكلات المفتوحة');
define('_AM_TAG_HELP_ISSUE', 'المشكلة #');
define('_AM_TAG_HELP_DATE', 'التاريخ');
define('_AM_TAG_HELP_TITLE', 'العنوان');
define('_AM_TAG_HELP_SUBMITTER', 'المُبلّغ');
