<?php

declare(strict_types=1);

/**
 * Rector configuration — XOOPS module DevOps baseline.
 *
 * Generated from the baseline template for profile: XOOPS 2.7 / PHP 8.2+
 * Overlay version: 1.5.0  (do not edit the marker line below)
 * xoops-overlay:profile=27x
 *
 * @see https://getrector.com/documentation/config-configuration
 *
 * @copyright 2002-2026 XOOPS Project (https://xoops.org)
 * @license   GNU GPL 2.0 or later (https://www.gnu.org/licenses/gpl-2.0.html)
 */

use Rector\CodeQuality\Rector\Expression\InlineIfToExplicitIfRector;
use Rector\Config\RectorConfig;
use Rector\DeadCode\Rector\ClassMethod\RemoveEmptyClassMethodRector;
use Rector\ValueObject\PhpVersion;
use Xoops\Rector\Set\XoopsSetList;

return RectorConfig::configure()
    ->withCache(__DIR__ . '/.build/rector')
    ->withPaths([__DIR__])
    // Pin the language level for this profile so refactors never overshoot the supported runtime.
    ->withPhpVersion(PhpVersion::PHP_82)
    ->withPhpSets(php82: true)
    ->withPreparedSets(
        deadCode: true,
        codeQuality: true,
        typeDeclarations: true,
        privatization: true,
    )
    // XOOPS-specific modernisation (DB query/exec split, removed PHP funcs, MyTextSanitizer +
    // Smarty PHP-API renames, …) from xoops/rector-xoops. Behaviour-preserving; also add
    // XoopsSetList::XOOPS_RISKY if you will review every diff (input filtering / escaping rewrites).
    ->withSets([XoopsSetList::XOOPS])
    // XOOPS legacy globals & dynamic handler patterns generate noise; skip what we cannot safely change.
    ->withSkip([
        __DIR__ . '/vendor',
        __DIR__ . '/common',
        __DIR__ . '/.build',
        __DIR__ . '/assets',
        __DIR__ . '/node_modules',
        __DIR__ . '/language',
        __DIR__ . '/templates',
        // XOOPS standard one-line file guard: defined('XOOPS_ROOT_PATH') || exit(...);
        InlineIfToExplicitIfRector::class,
        // Test doubles may define intentional no-op stubs matching core/module APIs.
        RemoveEmptyClassMethodRector::class => [__DIR__ . '/tests'],
        // Smarty-compiled or generated files, if any.
        '*/templates_c/*',
    ]);
