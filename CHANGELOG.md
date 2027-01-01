# Changelog

## Unreleased

- Rewrite the help page: overview, installation, usage, troubleshooting.
- Add the shared workspace and sortable tag list. Keep moderation in the tag management form.

## 3.0.0 RC1          [2026-12-16]

Requires: XOOPS 2.7.5+, PHP 8.2+ (verified on PHP 8.2.36 & 8.6.0), bundled Xoops\ModuleTools & Xoops\Helpers


- migrated from local class/Common to bundled Xoops\ModuleTools and Xoops\Helpers (Pagination, HtmlBuilder, Url::onSiteTarget, Data::toQueryString)
- ensured PHP 8.2 to 8.6 compatibility, including TagHandler count row destructuring and array/type safety
- standardized request input on Xmf\Request and tightened CSRF/permission checks across public and admin endpoints
- preserved modid filter across list pagination, More link, and view item pagination
- updated templates to SmartyExtensions plugins (render_pagination, render_alert) with logical RTL CSS and added Arabic language files

## 2.35.0 RC 2          [NOT RELEASED]

Dev: XOOPS 2.5.11, PHP 7.4.27,  PHP 8.1.2


- temp fix for strict typing (mamba)
- various cosmetics (mamba)

## 2.35.0 RC 1          [2021-12-21]

Dev: XOOPS 2.5.11, PHP 7.4.26,  PHP 8.1.0


- minimum PHP version: 7.4 (mamba)
- added Security.md file (mamba)
- DESC sorting of items by time https://github.com/mambax7/tag/issues/18
- fixed bug in tag_block_cloud.php (alain01/mamba) https://github.com/mambax7/tag/issues/15
- fixed version (alain01/mamba) https://github.com/mambax7/tag/issues/21
- commented out time sort as option for Top tags block (mamba)
- updated sample code (mamba)


## 2.35.0 Beta 4          [2021-12-15]

Dev: XOOPS 2.5.11, PHP 7.4.26,  PHP 8.1.0


- refactor tagBar() function into a class (mamba)
- various cosmetics (mamba)
- trigger_error() (mamba)
- fixed updateStats(): replaced ADD with AND in $criteria->add(new \Criteria('tag_modid', $modid), 'ADD'); (mamba)
- reversed missing tag_modid in getByLimit() (mamba)
- updated sample.php (mamba)
- reversed some changes in blocks.php (mamba)
- lowered limit_cloud_list from 100 to 10 (mamba)
- added xmnews plugin (mage)
- updated instructions for creating a plugin (mage)
- fix: when using the tags for the first time, the id was displayed in the field (maga)
- added Blocksadmin class (mamba)
- PHP 8.1 cosmetics and type hinting (mamba)
- $module_name in tag_index.tpl (alain01/mamba)
- fix for int required in TagHandler (alain01/mamba) https://github.com/mambax7/tag/issues/12
- added pull for summary for Publisher (alain01/mamba)
- deleted include/functions.php (mamba)
- fixed bug Number of tags (alain01/mamba) https://github.com/mambax7/tag/issues/13
- fixed bug in tag_block_cloud.php (alain01/mamba) https://github.com/mambax7/tag/issues/15
- deleted /test folder (alain01/mamba) https://github.com/mambax7/tag/issues/17
- commented out the code for the new flash cumules block (alain01/mamba)
- added Bootstrap 4 templates ((alain01) (see the /extra folder)



## 2.35.0 Beta 3          [2021-11-11]

Dev: XOOPS 2.5.11, PHP 7.4.25, PHP 8.0.12, PHP 8.1.0 Beta 5


- reverse refactoring (mamba)
- Condition can be replaced with 'min()'/'max()' call (mamba)
- Redundant cast to boolean (mamba)
- check for CriteriaCompo (mamba)
- refactor check for language file (mamba)
- Non-optimal if conditions (mamba)
- 'array_values(...)' misused (mamba)
- Unqualified function/constant reference (mamba)
- Method 'getTagData' is undefined (mamba)


## 2.35.0 Beta 2          [2021-11-03]

Dev: XOOPS 2.5.11, PHP 7.4.25, PHP 8.0.12, PHP 8.1.0 Beta 5


- various updates/cosmetics (mamba)
- PSR-12 Access modifiers shall be defined (mamba)
- trigger_error() (mamba)
- Unqualified function/constant reference (mamba)


## 2.35 Beta 1          [NOT RELEASED]

Dev: XOOPS 2.5.10, PHP 7.4.3 mySQL 5.7.28-log


+ fixed NOT IN GROUP BY error when using MySQL >= v5.7
+ fixed bug in index.php to limit number of tags in cloud (zyspec)
+ fixed font size (interval) calculation bug in list.tag.php (zyspec)
+ removed &$args_numeric (not used) in ./include/functions.php tag_parse_args() function (zyspec)
+ added new Help section (zyspec)
+ added module Issues display in help (zyspec)
+ created class and handler for stats (zyspec)
+ begin conversion to using object CRUD instead of direct SQL calls (zyspec)
+ eliminated multiple global usage instances (zyspec)
+ cleanup/update phpDoc comments (zyspec)
+ moved some functions to classes (zyspec)
+ changed page headers to use Tag\Common\Breadcrumb class (zyspec)
+ marked unused functions as @deprecated - will be removed later (zyspec)
+ added missing module icons folders (zyspec)
+ added tag search graphic (zyspec)
+ added check to make sure tag is active before showing results in search (zyspec)
+ created Tag\TagHandler::getTagData() to simplify/standardize code (zyspec)
+ fixed GROUP BY error when using MySQL >= v5.7 (Goffy)
+ fix $args['tag'] (Geekwright)

## 2.34 RC 2          [2019-02-11]

Dev: Xoops 2.5.10, PHP 7.3.2


+ bug fixes/updates (mamba)
+ fixes (aerograf)
+ Optimize images (mamba)
+ bug fixes (alfredx)

## 2.34 RC 1         [NOT RELEASED]

Dev: Xoops 2.5.9, PHP 7.2.3


+ update Help (mamba)
+ Updates for PayPal changes (zyspec)
+ added Contributing.md (mamba)
+ replaced include with require (mamba)
+ added 'true' for tokens in forms (mamba)
+ changed _handler to Handler (mamba)
+ reference mismatch (mamba)
+ added debug_backtrace (mamba)
+ namespaces, autoloading (mamba)
+ updates (mage)
+ started conversion to XMF (mamba)
      + updated addInfoBoxLine entries (mamba)
      + displayNavigation(basename(__FILE__))  (mamba)
      + changed to ->displayButton('left') (mamba)


## 2.33 RC 1         [2016-06-01]


+ added check for plugins in /class/plugins (in preparation for next version of XOOPS (mamba)
+ fixed XOOPS version check on install (zyspec)
+ fixed call to XoopsFormText in TagFormTag class (zyspec)
+ removed @version (mamba)
+ code cosmetics (mamba)
+ replaced < br /> with < br > (mamba)
+ XOOPS 2.5.8 and PHP 7 fixes (mamba)
+ addNavigation(basename(__FILE__)) (mamba)
+ Unnecessary double quotes (mamba)
+ reference mismatch (mamba)
+ Hardening to type safe (mamba)


## 2.33 Beta 1       [2014-12-05]


+ minor code cleanup (zyspec)
  * moved some hardcoded language strings to language files (zyspec)
  * file formatting (tabs-> 4 spaces) (zyspec)
  * improved PSRx coding compliance - cannot completely comply without (zyspec)
    breaking plugins distributed with other modules (zyspec)
  * replaced dirname(__FILE__) with __DIR__ (zyspec)
+ eliminated /Frameworks/art/functions.admin.php alternative since should be (zyspec)
  present in all versions of XOOPS >= 2.5.7 (zyspec)
+ utilize XoopsRequest for input vars (zyspec)
+ normalized Frameworks icons directory to be similar to other XOOPS modules (zyspec)
+ deprecated XoopsFormTag (modules should not create classes beginning with 'Xoops'). Created class TagFormTag to replace it. (zyspec)
+ merged Cumulus module for flash cloud block - Cumulus module no longer needed (zyspec)
+ fixed bug in display limit in .list.tag.php for both list and cloud (zyspec)
+ removed support for MySQL < 4.1.0 (zyspec)
+ added TagConstant class to improve code maintainability (zyspec)
+ improved HTML rendering (admin side) (zyspec)
+ modified module defines naming to standardize with other XOOPS modules (zyspec)
+ added randomquote ./plugin (zyspec)


## 2.32 Beta 2       [2014-04-23]


+ moved all images, CSS, and JS files to /assets (mamba)
+ renamed .html Smarty templates to .tpl (mamba)


## 2.32 Beta 1     [2013-08-12]


+ fixed pagination (mamba)
+ fixed updates and refresh of links in admin (mamba)
+ Items per page taken now from Preferences (mamba)
+ standardized look of the table in Tag Admin

## 2.31 Final [Dec. 12, 2012]


+ small code adjustments


## 2.31 Beta [July 10, 2011]


+ removed all icon files and point them to /Frameworks/moduleclasses (Mamba)
+ Updated GUI to XOOPS Module Standard (Mamba)
+ Fix tag phrase (Voltan)


## 2.3 Final [August 11th, 2010]


+ Fixed footer.php file inclusion


## 2.30 RC [October 12th, 2008]


+ For XOOPS 2.3+


## 2.0 [May 4th, 2008]


+ For XOOPS 2.3.0


## 1.60 [Jan 3rd, 2007]


+ Added global search


## 1.x   [Oct 29th, 2006]


+ Minor bugfix by Gizmhail
