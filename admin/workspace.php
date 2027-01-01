<?php

declare(strict_types=1);

use Xmf\Module\Helper;
use Xoops\ModuleTools\Admin\Workspace;

defined('XOOPS_ROOT_PATH') || exit;

$workspaceHelper = Helper::getHelper('tag');
$workspaceHelper->loadLanguage('modinfo');
$workspaceHelper->loadLanguage('common');

return ['pages' => [
    'home' => ['label' => _MI_TAG_ADMENU_INDEX, 'url' => 'index.php', 'kind' => 'home', 'icon' => 'house'],
    'admin.tag' => ['label' => _MI_TAG_ADMENU_EDIT, 'url' => 'admin.tag.php', 'kind' => 'list', 'icon' => 'tags'],
    'syn.tag' => ['label' => _MI_TAG_ADMENU_SYNCHRONIZATION, 'url' => 'syn.tag.php', 'kind' => 'tools', 'icon' => 'rotate'],
    'blocksadmin' => ['label' => constant('_CO_TAG_BLOCKS'), 'url' => 'blocksadmin.php', 'kind' => 'tools', 'icon' => 'cubes'],
    'tools' => \Xoops\ModuleTools\Admin\ModuleWorkspace::toolsPage(),
    'about' => ['label' => _MI_TAG_ADMIN_ABOUT, 'url' => 'about.php', 'kind' => 'tools', 'icon' => 'circle-info'],
    'help' => ['label' => _MI_TAG_WORKSPACE_HELP, 'url' => Workspace::helpUrl($workspaceHelper->getModule()),
        'kind' => 'tools', 'icon' => 'circle-question'],
]];
