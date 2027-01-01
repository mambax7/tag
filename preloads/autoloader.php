<?php declare(strict_types=1);

/**
 * Register the XoopsModules\Tag module namespace.
 */

$namespacePrefix = 'XoopsModules\Tag\\';
$classDirectory  = dirname(__DIR__) . '/class';

if (class_exists(\Xoops\ModuleTools\Module\NamespaceAutoloader::class)) {
    \Xoops\ModuleTools\Module\NamespaceAutoloader::register($namespacePrefix, $classDirectory);

    return;
}

// Installation fallback for the narrow interval before Composer is available.
spl_autoload_register(
    static function (string $class) use ($namespacePrefix, $classDirectory): void {
        if (!str_starts_with($class, $namespacePrefix)) {
            return;
        }

        $prefixLength  = strlen($namespacePrefix);
        $relativeClass = ltrim(substr($class, $prefixLength), '\\');
        if ($relativeClass === '') {
            return;
        }

        $file = $classDirectory . '/' . str_replace('\\', '/', $relativeClass) . '.php';
        if (is_file($file)) {
            require_once $file;
        }
    },
);
