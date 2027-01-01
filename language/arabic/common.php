<?php declare(strict_types=1);

$moduleDirName      = basename(dirname(__DIR__, 2));
$moduleDirNameUpper = \mb_strtoupper($moduleDirName);

\define('_CO_TAG_GDLIBSTATUS', 'دعم مكتبة GD: ');
\define('_CO_TAG_GDLIBVERSION', 'إصدار مكتبة GD: ');
\define('_CO_TAG_GDOFF', "<span style='font-weight: bold;'>معطّل</span> (لا تتوفر صور مصغرة)");
\define('_CO_TAG_GDON', "<span style='font-weight: bold;'>مفعّل</span> (الصور المصغرة متاحة)");
\define('_CO_TAG_IMAGEINFO', 'حالة الخادم');
\define('_CO_TAG_MAXPOSTSIZE', 'أقصى حجم مسموح للإرسال (post_max_size): ');
\define('_CO_TAG_MAXUPLOADSIZE', 'أقصى حجم مسموح للرفع (upload_max_filesize): ');
\define('_CO_TAG_MEMORYLIMIT', 'حد الذاكرة (memory_limit): ');
\define('_CO_TAG_METAVERSION', "<span style='font-weight: bold;'>إصدار بيانات التنزيلات:</span> ");
\define('_CO_TAG_OFF', "<span style='font-weight: bold;'>متوقف</span>");
\define('_CO_TAG_ON', "<span style='font-weight: bold;'>نشط</span>");
\define('_CO_TAG_SERVERPATH', 'مسار الخادم إلى جذر XOOPS: ');
\define('_CO_TAG_SERVERUPLOADSTATUS', 'حالة رفع الخادم: ');
\define('_CO_TAG_SPHPINI', "<span style='font-weight: bold;'>معلومات من ملف php.ini:</span>");
\define('_CO_TAG_UPLOADPATHDSC', 'ملاحظة: يجب أن يحتوي مسار الرفع على المسار الكامل للمجلد.');

\define('_CO_TAG_PRINT', "<span style='font-weight: bold;'>طباعة</span>");
\define('_CO_TAG_PDF', "<span style='font-weight: bold;'>إنشاء PDF</span>");

\define('_CO_TAG_UPGRADEFAILED0', "فشل التحديث - تعذرت إعادة تسمية الحقل '%s'");
\define('_CO_TAG_UPGRADEFAILED1', 'فشل التحديث - تعذرت إضافة حقول جديدة');
\define('_CO_TAG_UPGRADEFAILED2', "فشل التحديث - تعذرت إعادة تسمية الجدول '%s'");
\define('_CO_TAG_ERROR_COLUMN', 'تعذر إنشاء العمود في قاعدة البيانات: %s');
\define('_CO_TAG_ERROR_BAD_XOOPS', 'تتطلب هذه الوحدة XOOPS %s+ (المثبت حالياً %s)');
\define('_CO_TAG_ERROR_BAD_PHP', 'تتطلب هذه الوحدة إصدار PHP %s+ (المثبت حالياً %s)');
\define('_CO_TAG_ERROR_TAG_REMOVAL', 'تعذرت إزالة الوسوم من وحدة الوسوم');

\define('_CO_TAG_FOLDERS_DELETED_OK', 'تم حذف مجلدات الرفع');

\define('_CO_TAG_ERROR_BAD_DEL_PATH', 'تعذر حذف المجلد %s');
\define('_CO_TAG_ERROR_BAD_REMOVE', 'تعذر حذف %s');
\define('_CO_TAG_ERROR_NO_PLUGIN', 'تعذر تحميل الإضافة');

\define('_CO_TAG_DIRNAME', basename(dirname(__DIR__, 2)));
\define('_CO_TAG_HELP_HEADER', __DIR__ . '/../english/help/helpheader.tpl');
\define('_CO_TAG_BACK_2_ADMIN', 'العودة إلى إدارة ');
\define('_CO_TAG_OVERVIEW', 'نظرة عامة');

\define('_CO_TAG_DISCLAIMER', 'إخلاء المسؤولية');
\define('_CO_TAG_LICENSE', 'الترخيص');
\define('_CO_TAG_SUPPORT', 'الدعم');

\define('_CO_TAG_LOAD_SAMPLEDATA', 'استيراد بيانات تجريبية (سيتم حذف جميع البيانات الحالية)');
\define('_CO_TAG_LOAD_SAMPLEDATA_CONFIRM', 'هل أنت متأكد من استيراد البيانات التجريبية؟ (سيتم حذف جميع البيانات الحالية)');
\define('_CO_TAG_LOAD_SAMPLEDATA_SUCCESS', 'تم استيراد البيانات التجريبية بنجاح');
\define('_CO_TAG_SAVE_SAMPLEDATA', 'تصدير الجداول إلى YAML');
\define('_CO_TAG_SAVE_SAMPLEDATA_SUCCESS', 'تم تصدير الجداول إلى YAML بنجاح');
\define('_CO_TAG_CLEAR_SAMPLEDATA', 'مسح البيانات التجريبية');
\define('_CO_TAG_CLEAR_SAMPLEDATA_OK', 'تم مسح البيانات التجريبية');
\define('_CO_TAG_CLEAR_SAMPLEDATA_CONFIRM', 'هل أنت متأكد من مسح البيانات التجريبية؟');
\define('_CO_TAG_EXPORT_SCHEMA', 'تصدير بنية قاعدة البيانات إلى YAML');
\define('_CO_TAG_EXPORT_SCHEMA_SUCCESS', 'تم تصدير البنية بنجاح');
\define('_CO_TAG_EXPORT_SCHEMA_ERROR', 'خطأ: فشل تصدير البنية');
\define('_CO_TAG_SHOW_SAMPLE_BUTTON', 'إظهار زر البيانات التجريبية؟');
\define('_CO_TAG_SHOW_SAMPLE_BUTTON_DESC', 'إذا كان نعم، يظهر زر إضافة البيانات التجريبية للمشرف.');
\define('_CO_TAG_HIDE_SAMPLEDATA_BUTTONS', 'إخفاء أزرار الاستيراد');
\define('_CO_TAG_SHOW_SAMPLEDATA_BUTTONS', 'إظهار أزرار الاستيراد');
\define('_CO_TAG_LOAD_SAMPLEDATA_FAILURE', 'فشل استيراد البيانات التجريبية');

\define('_CO_TAG_CONFIRM', 'تأكيد');

\define('_CO_TAG_BROWSETOTOPIC', "<span style='font-weight: bold;'>تصفح العناصر أبجدياً</span>");
\define('_CO_TAG_OTHER', 'أخرى');
\define('_CO_TAG_ALL', 'الكل');

\define('_CO_TAG_ACCESSRIGHTS', 'صلاحيات الوصول');
\define('_CO_TAG_ACTION', 'الإجراء');
\define('_CO_TAG_ACTIVERIGHTS', 'الصلاحيات النشطة');
\define('_CO_TAG_BADMIN', 'إدارة الكتل');
\define('_CO_TAG_BLKDESC', 'الوصف');
\define('_CO_TAG_CBCENTER', 'الوسط الأوسط');
\define('_CO_TAG_CBLEFT', 'الوسط الأيسر');
\define('_CO_TAG_CBRIGHT', 'الوسط الأيمن');
\define('_CO_TAG_SBLEFT', 'العمود الجانبي الأول');
\define('_CO_TAG_SBRIGHT', 'العمود الجانبي الثاني');
\define('_CO_TAG_SIDE', 'الموضع');
\define('_CO_TAG_TITLE', 'العنوان');
\define('_CO_TAG_VISIBLE', 'مرئي');
\define('_CO_TAG_VISIBLEIN', 'مرئي في');
\define('_CO_TAG_WEIGHT', 'الترتيب');

\define('_CO_TAG_PERMISSIONS', 'الصلاحيات');
\define('_CO_TAG_BLOCKS', 'إدارة الكتل');
\define('_CO_TAG_BLOCKS_DESC', 'إدارة الكتل والمجموعات');

\define('_CO_TAG_BLOCKS_MANAGMENT', 'إدارة');
\define('_CO_TAG_BLOCKS_ADDBLOCK', 'إضافة كتلة جديدة');
\define('_CO_TAG_BLOCKS_EDITBLOCK', 'تحرير كتلة');
\define('_CO_TAG_BLOCKS_CLONEBLOCK', 'نسخ كتلة');

\define('_CO_TAG_AGDS', 'مجموعات المشرفين');
\define('_CO_TAG_BCACHETIME', 'مدة التخزين المؤقت');
\define('_CO_TAG_BLOCKS_ADMIN', 'إدارة الكتل');
\define('_CO_TAG_UPDATE_SUCCESS', 'تم التحديث بنجاح');

\define('_CO_TAG_TPLSETS', 'إدارة القوالب');
\define('_CO_TAG_GENERATE', 'توليد');
\define('_CO_TAG_FILENAME', 'اسم الملف');

\define('_CO_TAG_ADMENU_MIGRATE', 'ترحيل');
\define('_CO_TAG_FOLDER_YES', 'المجلد "%s" موجود');
\define('_CO_TAG_FOLDER_NO', 'المجلد "%s" غير موجود.');
\define('_CO_TAG_SHOW_DEV_TOOLS', 'إظهار زر أدوات التطوير؟');
\define('_CO_TAG_SHOW_DEV_TOOLS_DESC', 'إذا كان نعم، يظهر تبويب الترحيل وأدوات التطوير للمشرف.');
\define('_CO_TAG_ADMENU_FEEDBACK', 'ملاحظات');
\define('_CO_TAG_MIGRATE_OK', 'تم ترحيل قاعدة البيانات إلى البنية الحالية.');
\define('_CO_TAG_MIGRATE_WARNING', 'تحذير: مخصص للمطورين فقط.');
\define('_CO_TAG_MIGRATE_SCHEMA_OK', 'تمت كتابة ملف البنية الحالي');

\define('_CO_TAG_NEW_VERSION', 'إصدار جديد: ');

\define('_CO_TAG_AVAILABLE', "<span style='color: green;'>متاح</span>");
\define('_CO_TAG_NOTAVAILABLE', "<span style='color: red;'>غير متاح</span>");
\define('_CO_TAG_NOTWRITABLE', "<span style='color: red;'>ينبغي أن تكون الصلاحيات ( %d ) ولكنها ( %d )</span>");
\define('_CO_TAG_CREATETHEDIR', 'إنشاء');
\define('_CO_TAG_SETMPERM', 'تعيين الصلاحية');
\define('_CO_TAG_DIRCREATED', 'تم إنشاء المجلد');
\define('_CO_TAG_DIRNOTCREATED', 'تعذر إنشاء المجلد');
\define('_CO_TAG_PERMSET', 'تم تعيين الصلاحية');
\define('_CO_TAG_PERMNOTSET', 'تعذر تعيين الصلاحية');
\define('_CO_TAG_FILECOPIED', 'تم نسخ الملف');
\define('_CO_TAG_FILENOTCOPIED', 'تعذر نسخ الملف');

\define('_CO_TAG_CONFIG_EXT_IMAGE', 'إعدادات الصور الخارجية');
\define('_CO_TAG_CONFIG_STYLING_START', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">:: ');
\define('_CO_TAG_CONFIG_STYLING_END', ' ::</span> ');
\define('_CO_TAG_CONFIG_STYLING_DESC_START', '<span style="color: #FF0000; font-size: Small;">');
\define('_CO_TAG_CONFIG_STYLING_DESC_END', '</span> ');
\define('_CO_TAG_PREFERENCE_BREAK_CONFIG_IMAGE', constant('_CO_TAG_CONFIG_STYLING_START') . constant('_CO_TAG_CONFIG_EXT_IMAGE') . constant('_CO_TAG_CONFIG_STYLING_END'));
\define('_CO_TAG_IMAGE_WIDTH', 'عرض عرض الصورة');
\define('_CO_TAG_IMAGE_WIDTH_DSC', 'عرض عرض الصورة');
\define('_CO_TAG_IMAGE_HEIGHT', 'ارتفاع عرض الصورة');
\define('_CO_TAG_IMAGE_HEIGHT_DSC', 'ارتفاع عرض الصورة');
\define('_CO_TAG_IMAGE_CONFIG', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">--- إعدادات الصور الخارجية ---</span> ');
\define('_CO_TAG_IMAGE_CONFIG_DSC', '');
\define('_CO_TAG_IMAGE_UPLOAD_PATH', 'مسار رفع الصور');
\define('_CO_TAG_IMAGE_UPLOAD_PATH_DSC', 'مسار رفع الصور');
\define('_CO_TAG_IMAGE_FILE_SIZE', 'حجم ملف الصورة (بالبايت)');
\define('_CO_TAG_IMAGE_FILE_SIZE_DSC', 'الحد الأقصى لحجم ملف الصورة (بالبايت)');

\define('_CO_TAG_STATS_SUMMARY', 'إحصائيات الوحدة');
\define('_CO_TAG_TOTAL_CATEGORIES', 'التصنيفات:');
\define('_CO_TAG_TOTAL_ITEMS', 'العناصر');
\define('_CO_TAG_TOTAL_OFFLINE', 'غير منشور');
\define('_CO_TAG_TOTAL_PUBLISHED', 'منشور');
\define('_CO_TAG_TOTAL_REJECTED', 'مرفوض');
\define('_CO_TAG_TOTAL_SUBMITTED', 'مرسل');

\define('_CO_TAG_ERROR403', 'غير مصرح لك بعرض هذه الصفحة!');

\define('_CO_TAG_TRUNCATE_LENGTH', 'عدد الأحرف لاختصار النصوص الطويلة');
\define('_CO_TAG_TRUNCATE_LENGTH_DESC', 'تحديد الحد الأقصى لعدد الأحرف عند اختصار الحقول النصية الطويلة');
\define('_CO_TAG_DELETE_BLOCK_CONFIRM', 'هل أنت متأكد من حذف هذه الكتلة؟');

define('_CO_TAG_CLONE', 'استنساخ');
define('_CO_TAG_CLONE_DSC', 'استنساخ الوحدة بسهولة عبر إدخال الاسم الجديد.');
define('_CO_TAG_CLONE_TITLE', 'استنساخ %s');
define('_CO_TAG_CLONE_NAME', 'اختر اسماً للوحدة الجديدة');
define('_CO_TAG_CLONE_NAME_DSC', 'لا تستخدم أحرفاً خاصة أو اسماً موجوداً مسبقاً.');
define('_CO_TAG_CLONE_INVALIDNAME', 'خطأ: اسم وحدة غير صالح!');
define('_CO_TAG_CLONE_EXISTS', 'خطأ: اسم الوحدة مستخدم مسبقاً!');
define('_CO_TAG_CLONE_CONGRAT', 'تم إنشاء %s بنجاح!');
define('_CO_TAG_CLONE_IMAGEFAIL', 'تعذر إنشاء شعار الوحدة الجديدة.');
define('_CO_TAG_CLONE_FAIL', 'تعذر إنشاء النسخة الجديدة.');

\define('_CO_TAG_GENERATE_JSONLD', 'توليد بيانات JSON-LD المهيكلة');
\define('_CO_TAG_GENERATE_JSONLD_DESC', 'إضافة بيانات مهيكلة لتحسين فهم محركات البحث للمحتوى');

define('_CO_TAG_REPO_NOT_FOUND', 'المستودع غير موجود: ');
define('_CO_TAG_NO_REL_FOUND', 'الإصدار غير موجود: ');
