<?php

declare(strict_types=1);

// An explicitly requested runtime must boot successfully.
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/helpers/RequiresXoops.php';

$xoopsRoot = getenv('XOOPS_ROOT_PATH') ?: '';
$integration = $xoopsRoot !== '';
if ($integration) {
    $mainfile = rtrim($xoopsRoot, '/\\') . '/mainfile.php';
    if (! is_file($mainfile)) {
        throw new RuntimeException('XOOPS_ROOT_PATH must contain a configured mainfile.php');
    }
    require_once $mainfile;
    if (! function_exists('xoops_load') || ! isset($GLOBALS['xoopsDB'])) {
        throw new RuntimeException('Requested XOOPS runtime did not boot');
    }
} elseif (is_file(__DIR__ . '/unit-bootstrap.php')) {
    require_once __DIR__ . '/unit-bootstrap.php';
}

define('XOOPS_OVERLAY_INTEGRATION', $integration);
