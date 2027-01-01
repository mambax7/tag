<?php

declare(strict_types=1);

// Module runtime check: works on PHP 7.4 without Composer or a booted site.
if (PHP_SAPI !== 'cli') {
    exit;
}
$root = dirname(__DIR__);
$config = json_decode(file_get_contents($root . '/.xoops-devops.json'), true, 512, JSON_THROW_ON_ERROR);
$mode = $argv[1] ?? 'module';
$errors = [];
if ($mode === 'lint') {
    $files = new RecursiveIteratorIterator(new RecursiveCallbackFilterIterator(
        new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS),
        static function ($file) {
            return ! $file->isLink() && ! in_array($file->getFilename(), ['.git', '.build', 'vendor', 'node_modules', 'templates_c', '.idea'], true);
        }
    ));
    $count = 0;
    foreach ($files as $file) {
        if ($file->getExtension() !== 'php' || in_array($file->getPathname(), [
            $root . DIRECTORY_SEPARATOR . 'rector.php', $root . DIRECTORY_SEPARATOR . '.php-cs-fixer.dist.php',
        ], true)) {
            continue;
        }
        ++$count;
        try {
            token_get_all(file_get_contents($file->getPathname()), TOKEN_PARSE);
        } catch (ParseError $e) {
            $errors[] = $file->getPathname() . ':' . $e->getLine() . ' ' . $e->getMessage();
        }
    }
    echo "PHP " . PHP_VERSION . ": $count files\n";
} elseif ($mode === 'baseline') {
    foreach (['phpstan-baseline.neon', 'phpstan-tests-baseline.neon'] as $file) {
        $path = $root . '/' . $file;
        if (is_link($path) || ! is_file($path) || hash('sha256', str_replace("\r\n", "\n", file_get_contents($path))) !== 'ed66bd30693e70b05f2dc0aa7a5c821a368a0836661bc6853eb5822e9190fb3b') {
            $errors[] = "Refusing to replace $file. Review existing findings manually.";
        }
    }
} elseif ($mode === 'release') {
    require_once __DIR__ . '/requirements.php';
    $minimums = moduleMinimums(file_get_contents($root . '/xoops_version.php'));
    if (! isset($minimums['xoops'], $minimums['php'])) {
        $errors[] = 'Release requires literal min_xoops and min_php';
    } else {
        printf("<!-- min_xoops: %s, min_php: %s -->\n", $minimums['xoops'], $minimums['php']);
    }
} elseif ($mode === 'module') {
    require_once __DIR__ . '/requirements.php';
    $source = file_get_contents($root . '/xoops_version.php');
    $errors = moduleRequirementErrors(moduleMinimums($source), '2.7', '8.2');
    if (! preg_match('~[\'"]version[\'"]\s*(?:\]\s*=|=>)\s*[\'"]([0-9][\w.+-]*)[\'"]~', $source, $match)) {
        $errors[] = 'Cannot resolve the module version in xoops_version.php';
    } elseif (glob($root . '/sql/*_migrate.yml')) {
        $version = explode('+', $match[1])[0];
        $parts = explode('-', $version, 2);
        $suffix = str_replace('.', '_', $parts[0]) . (isset($parts[1]) ? '_' . substr($parts[1], 0, 8) : '');
        $file = $root . '/sql/' . $config['module'] . '_' . $suffix . '_migrate.yml';
        // Known XMF overrides must identify both the requested and shipped file.
        $override = $root . '/class/Common/Migrate.php';
        if (! is_file($file) && is_file($override) && isset($parts[1])) {
            $code = file_get_contents($override);
            $stable = $root . '/sql/' . $config['module'] . '_' . str_replace('.', '_', $parts[0]) . '_migrate.yml';
            if (strpos($code, basename($file)) !== false && strpos($code, basename($stable)) !== false) {
                $file = $stable;
            }
        }
        if (! is_file($file) || ! filesize($file)) {
            $errors[] = 'The version in xoops_version.php is ' . $match[1] . ', so an update of the module looks for sql/' . basename($file) . '. This file is missing or empty.';
        }
    }
    if (PHP_VERSION_ID < $config['phpVersion']) {
        $errors[] = 'PHP is below the configured profile';
    }
} else {
    $errors[] = 'Unknown check: ' . $mode;
}
foreach ($errors as $error) {
    fwrite(STDERR, $error . PHP_EOL);
}
exit($errors ? 1 : 0);
