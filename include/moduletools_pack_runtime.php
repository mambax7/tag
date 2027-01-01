<?php

declare(strict_types=1);

use Xoops\ModuleTools\Bootstrap;

defined('XOOPS_ROOT_PATH') || exit;

function tag_pack_runtime_error(): string
{
    if (!class_exists(Bootstrap::class)) {
        return 'ModuleTools 1.12.0 or later is required.';
    }

    $status = Bootstrap::checkRuntime('1.9.0', '1.12.0');

    return $status['ok'] ? '' : Bootstrap::statusMessage($status);
}
