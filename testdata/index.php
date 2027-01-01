<?php

declare(strict_types=1);

use Xoops\ModuleTools\Common\SampleDataAdmin;
use XoopsModules\Tag\Helper;

require dirname(__DIR__, 3) . '/include/cp_header.php';
require_once dirname(__DIR__) . '/preloads/autoloader.php';

SampleDataAdmin::serve(Helper::getInstance());
