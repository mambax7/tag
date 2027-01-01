<?php declare(strict_types=1);

namespace XoopsModules\Tag;

/*
 You may not change or alter any portion of this comment or credits
 of supporting developers from this source code or any supporting source code
 which is considered copyrighted (c) material of the original comment or credit authors.

 This program is distributed in the hope that it will be useful,
 but WITHOUT ANY WARRANTY; without even the implied warranty of
 MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
 */
/**
 * Configurator Class
 *
 * @copyright   2000-2026 XOOPS Project (https://xoops.org)
 * @license     GNU GPL 2.0 or later (https://www.gnu.org/licenses/gpl-2.0.html)
 * @author      XOOPS Development Team
 * @since       1.05
 */

/**
 * Class Configuration
 */
class Configuration implements ConfigurationInterface
{
    protected array $config = [];
    protected array $data   = [];
    protected       $default;

    public function load(string $path)
    {
        $filename = \basename($path); // $filename now contains 'config.php'
        $name     = \pathinfo($filename, \PATHINFO_FILENAME); // $name now contains 'config'
        $this->config[$name] = require $path;
    }

    /**
     * Load configuration data from multiple files.
     *
     * @param array $files An associative array where keys are the configuration names and values are the file paths
     */
    final public function loadFiles(array $files)
    {
        foreach ($files as $name => $path) {
            if (\file_exists($path) && is_file($path)) {
                $this->config[$name] = require $path;
            } else {
                throw new \RuntimeException("Configuration file not found: {$path}");
            }
        }
    }

    final public function get(string $key, $default = null)
    {
        $this->default = $default;

        $sections = \explode('.', $key);
        $data     = $this->config;

        foreach ($sections as $section) {
            if (isset($data[$section])) {
                $data = $data[$section];
            } else {
                $data = $default;
                break;
            }
        }

        return $data;
    }

    final public function exists(string $key): bool
    {
        return $this->get($key) !== $this->default;
    }

    final public function merge(array $base, array $replacements): array
    {
        return array_replace_recursive($base, $replacements);
    }
}
