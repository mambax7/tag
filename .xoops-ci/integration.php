<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    exit;
}
$root = getenv('XOOPS_ROOT_PATH');
if (! $root || ! is_file($root . '/mainfile.php')) {
    throw new RuntimeException('Set XOOPS_ROOT_PATH to a configured disposable XOOPS htdocs directory.');
}
$config = json_decode(file_get_contents(dirname(__DIR__) . '/.xoops-devops.json'), true, 512, JSON_THROW_ON_ERROR);
$module = $config['module'];
if (realpath($root . '/modules/' . $module) !== dirname(__DIR__)) {
    throw new RuntimeException('The site must use this checkout as its installed module.');
}
$_SERVER['HTTP_HOST'] = $_SERVER['SERVER_NAME'] = getenv('XOOPS_TEST_HOST') ?: 'localhost';
$_SERVER['REQUEST_URI'] = $_SERVER['PHP_SELF'] = $_SERVER['SCRIPT_NAME'] = '/modules/' . $module . '/index.php';
$_SERVER['SCRIPT_FILENAME'] = dirname(__DIR__) . '/index.php';
$_SERVER['REQUEST_METHOD'] = 'GET';
$_SERVER['REMOTE_ADDR'] = '127.0.0.1';
$passed = false;
// Some XOOPS error handlers exit with a success status before assertions run.
register_shutdown_function(static function () use (&$passed) {
    if (! $passed) {
        fwrite(STDERR, "XOOPS integration did not complete\n");
        exit(1);
    }
});
require $root . '/mainfile.php';
$installed = xoops_getHandler('module')->getByDirname($module);
if (! $installed || ! $installed->getVar('isactive') || ! $installed->getInfo('version')) {
    throw new RuntimeException('Module unavailable: ' . $module);
}
foreach ($installed->getInfo('tables') ?: [] as $table) {
    if (! preg_match('/^\w+$/D', $table) || ! $xoopsDB->query('SELECT 1 FROM ' . $xoopsDB->prefix($table) . ' LIMIT 1')) {
        throw new RuntimeException('Cannot read table ' . $table);
    }
}
$passed = true;
echo "XOOPS integration passed for $module\n";
