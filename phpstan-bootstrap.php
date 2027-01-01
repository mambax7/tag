<?php

declare(strict_types=1);

/**
 * PHPStan bootstrap — XOOPS module DevOps baseline.
 *
 * Defines the legacy XOOPS constants/globals that static analysis needs to "see"
 * but that only exist at runtime inside a booted XOOPS instance.
 *
 * xoops-overlay:profile=27x
 */

// Common XOOPS path constants referenced by modules at analysis time.
if (! defined('XOOPS_ROOT_PATH')) {
    define('XOOPS_ROOT_PATH', __DIR__);
}
if (! defined('XOOPS_TRUST_PATH')) {
    define('XOOPS_TRUST_PATH', __DIR__);
}
if (! defined('XOOPS_URL')) {
    define('XOOPS_URL', 'https://localhost');
}
if (! defined('_CHARSET')) {
    define('_CHARSET', 'utf-8');
}

// XOOPS language/english/global.php names. Never load the runtime during analysis.
$coreNames = <<<'NAMES'
_ADD _ADDIMAGE _ALIGN _ALL _ALLOWEDCHAR _AM_ADDSMILE _AM_DISPLAYF _AM_MODULEADMIN_MISSING _AM_SMILECODE
_AM_SMILEEMOTION _ASCENDING _AUTHOR _BACK _CANCEL _CENTER _CHARSET _CLONE _CLOSE _COLOR _COMMENTS
_CONTAINS _CPHOME _CREDITS _CURRCHAR _DATE _DATESTRING _DAY _DAYS _DBDATESTRING _DBTIMESTAMPSTRING
_DBTIMESTRING _DB_QUERY_ERROR _DELETE _DESCENDING _DESCRIPTION _DISABLEHTML _DISABLESMILEY _DROPFILESHERE
_EDIT _EMPTYERROR _ENDSWITH _ENTERCODE _ENTEREMAIL _ENTERIMGPOS _ENTERIMGURL _ENTERQUOTE _ENTERTEXTBOX
_ENTERURL _ENTERWEBTITLE _ERRORIMGPOS _ERRORS _EXAMPLE _FAILFETCHIMG _FAILSAVEIMG _FAILUPLOAD _FETCHING
_FLAT _FONT _FORMATPROGRESS _FORM_ENTER _GO _GUESTS _HOUR _HOURS _IFNOTRELOAD _IMAGE _IMAGECAT _IMAGEFILE
_IMAGEMIME _IMAGENAME _IMGDISPLAY _IMGMANAGER _IMGMAXHEIGHT _IMGMAXSIZE _IMGMAXWIDTH _IMGPOSRORL
_IMGWEIGHT _INFO _LANGCODE _LEFT _LICENCE _LIST _LOGIN _LOGOUT _MAIN _MANUAL _MATCHES
_MAXHEIGHTIMAGEERROR _MAXWIDTHIMAGEERROR _MD_ADDIMGCAT _MD_ASFILE _MD_EDITIMGCAT _MD_IMGCATDISPLAY
_MD_IMGCATNAME _MD_IMGCATRGRP _MD_IMGCATSTRTYPE _MD_IMGCATWEIGHT _MD_IMGCATWGRP _MD_IMGMAIN _MD_INDB
_MD_MESSAGEC _MD_STRTYOPENG _MEDIUMDATESTRING _MEMBERS _MESSAGEICON _MESSAGETOOLONG _MINHEIGHTIMAGEERROR
_MINSIZEERROR _MINUTE _MINUTES _MINWIDTHIMAGEERROR _MODULENOEXIST _MONTH _MORE _MULTIPAGE _MUSTWABLE
_NESTED _NEWESTFIRST _NO _NOCACHE _NOCOMMENTS _NOFILESERROR _NOIMAGESAVAILABLE _NONE _NOPERM _NOTITLE
_NUMIMAGES _OFF _OK _OLDESTFIRST _ON _ONLEAVE _ONLINEPHRASE _ONLINEPHRASEX _OPTIONS _PASSWORD _PAUSED
_PDF _PLEASEWAIT _PLZCOMPLETE _POSTANON _POSTEDBY _PREFERENCES _PREVIEW _PRINT _PROCESSINGDROPPEDFILES
_PROFILE _QUOTE _QUOTEC _RE _READS _REGISTER _REPLY _REQUIRED _RESET _RETRY _RETRYFAILTOOMANYITEMS _RIGHT
_SEARCH _SECOND _SECONDS _SELECT _SELECTFILES _SEND _SENDEMAILTO _SENDPMTO _SHORTDATESTRING _SIZE
_SIZEERROR _STARTSWITH _SUBJECT _SUBMIT _TAKINGBACK _THREADED _TITLE _TOOMANYITEMSERROR _TYPEERROR
_UNSUPPORTEDBROWSERIOS8SAFARI _UPLOAD _USERNAME _VERSION _VISITWEBSITE _WAITINGFORRESPONSE _WEEK
_WELCOMETO _WHOSONLINE _XOBJ_ERR_REQUIRED _XOBJ_ERR_SHORTERTHAN _YES _YOURHOME
NAMES;
foreach (explode(' ', str_replace("\n", ' ', $coreNames)) as $constant) {
    if (! defined($constant)) {
        define($constant, in_array($constant, ['_SECONDS', '_MINUTES', '_HOURS', '_DAYS', '_WEEKS', '_MONTHS', '_YEARS'], true) ? '%s ' . $constant : $constant);
    }
}

// Language files may require a configured XOOPS site. Never execute them in analysis.
// Generate literal definitions only, with no includes, eval or application bootstrap.
$files = glob(__DIR__ . '/language/english/*.php');
foreach ($files === false ? [] : $files as $file) {
    $source = file_get_contents($file);
    if (false === $source) {
        continue;
    }
    preg_match_all('~\bdefine\s*\(\s*["\'](_[A-Z][A-Z0-9_]*)["\']\s*,\s*(?:([\'"])(.*?)\2\s*\))?~i', $source, $names, PREG_SET_ORDER);
    foreach ($names as $definition) {
        $constant = $definition[1];
        if (! defined($constant)) {
            define($constant, $definition[3] ?? $constant);
        }
    }
}
