<?php declare(strict_types=1);

namespace XoopsModules\Tag;

/**
 * Class Utility
 */
class Utility extends \Xoops\ModuleTools\Common\SysUtility
{
    //--------------- Custom module methods -----------------------------
    /**
     * Load Tag module configs
     *
     * @return array|mixed|null
     */
    public static function loadConfig()
    {
        static $moduleConfig;

        if (null === $moduleConfig) {
            $moduleConfig = [];
            $helper       = \XoopsModules\Tag\Helper::getInstance();
            if ($GLOBALS['xoopsModule'] instanceof \XoopsModule
                && !empty($GLOBALS['xoopsModuleConfig'])
                && ($helper->getDirname() === $GLOBALS['xoopsModule']->getVar('dirname', 'n'))) {
                $moduleConfig = $GLOBALS['xoopsModuleConfig'];
            } else {
                $mid = $helper->getModule()->getVar('mid');
                /** @var \XoopsConfigHandler $configHandler */
                $configHandler = \xoops_getHandler('config');

                $criteria = new \Criteria('conf_modid', $mid);
                $configs = $configHandler->getConfigs($criteria);
                /** @var \XoopsConfigItem $obj */
                foreach ($configs as $obj) {
                    $moduleConfig[$obj->getVar('conf_name')] = $obj->getConfValueForOutput();
                }
                unset($configs, $criteria);
            }
            if (\is_file($helper->path('include/plugin.php'))) {
                $customConfig = require $helper->path('include/plugin.php');
                $moduleConfig = \array_merge($moduleConfig, $customConfig);
            }
        }

        return $moduleConfig;
    }

    /**
     * Define URL_DELIMITER Constant
     *
     * return void
     */
    public static function defineUrlDelimiter(): void
    {
        if (\defined('URL_DELIMITER')) {
            if (!\in_array(URL_DELIMITER, ['?', '/'], true)) {
                exit('Security Violation');
            }
        } else {
            $moduleConfig = self::loadConfig();
            if (empty($moduleConfig['do_urw'])) {
                \define('URL_DELIMITER', '?');
            } else {
                \define('URL_DELIMITER', '/');
            }
        }
    }

    /**
     * Get the tag delimiter
     *
     * @return array|mixed
     */
    public static function getDelimiter()
    {
        \XoopsModules\Tag\Helper::getInstance()->loadLanguage('config');
        //xoops_loadLanguage('config', 'tag');
        $retVal = [',', ' ', '|', ';'];

        if (!empty($GLOBALS['tag_delimiter'])) {
            $retVal = $GLOBALS['tag_delimiter'];
        } else {
            $moduleConfig = self::loadConfig();
            if (!empty($moduleConfig['tag_delimiter'])) {
                $retVal = $moduleConfig['tag_delimiter'];
            }
        }

        return $retVal;
    }

    /**
     * Function to parse arguments for a page according to $_SERVER['REQUEST_URI']
     *
     *
     * @param array|null $args        array of indexed variables: name and value pass-by-reference
     * @param array|null $args_string array of string variable values pass-by-reference
     * @return bool true on args parsed
     */

    /* known issues:
     * - "/" in a string
     * - "&" in a string
     */
    public static function parseArgs(?array &$args = null, ?array &$args_string = null): bool
    {
        $args_abb    = [
            'c' => 'catid',
            'm' => 'modid',
            's' => 'start',
            't' => 'tag',
        ];
        $args        ??= [];
        $args_string ??= [];
        $requestUri  = $_SERVER['REQUEST_URI'] ?? '';
        if (\preg_match('/[^\?]*\.php[\/|\?]([^\?]*)/i', $requestUri, $matches)) {
            $vars = \preg_split('/[\/|&]/', $matches[1]);
            $vars = \array_map('\trim', $vars);
            foreach ($vars as $var) {
                if (\is_numeric($var)) {
                    $args_string[] = $var;
                } elseif (false !== mb_strpos($var, '=')) {
                    $parsed = [];
                    \parse_str($var, $parsed);
                    $args = \array_merge($args, $parsed);
                } elseif ('' !== $var && \is_numeric(mb_substr($var, 1))) {
                    $prefix = mb_strtolower($var[0]);
                    if (isset($args_abb[$prefix])) {
                        $args[$args_abb[$prefix]] = (int)mb_substr($var, 1);
                    }
                } elseif ('' !== $var) {
                    $args_string[] = \urldecode($var);
                }
            }
        }

        return !((0 == \count($args) + \count($args_string)));
    }


    /**
     * Function to parse tags(keywords) upon defined delimiters
     *
     * @param string $text_tag text to be parsed
     *
     * @return array containing parsed tags
     * @deprecated
     */
    public static function tag_parse_tag(string $text_tag): array{

        $trace = \debug_backtrace(\DEBUG_BACKTRACE_IGNORE_ARGS, 1);
        \trigger_error(__FUNCTION__ . " is deprecated, called from {$trace[0]['file']} line {$trace[0]['line']}", E_USER_DEPRECATED);
        $GLOBALS['xoopsLogger']->addDeprecated(
            'Tag Module: ' . __FUNCTION__ . " function is deprecated since Tag 2.3.4, please use 'Tag\Utility::parseTag() method instead." . " Called from {$trace[0]['file']} line {$trace[0]['line']}"
        );

        return self::parseTag($text_tag);
    }

    /**
     * Function to parse tags(keywords) upon defined delimiters
     *
     * @param string $text_tag text to be parsed
     *
     * @return array containing parsed tags
     */
    public static function parseTag(string $text_tag): array
    {
        $tags = [];
        if (!empty($text_tag)) {
            $delimiters = self::getDelimiter();
            $tags_raw   = \explode(',', \str_replace($delimiters, ',', $text_tag));
            $tags       = \array_filter(\array_map('\trim', $tags_raw)); // removes all array elements === false
        }

        return $tags;
    }
}
