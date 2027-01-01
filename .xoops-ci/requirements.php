<?php

declare(strict_types=1);

/** @return array<string,string> */
function moduleMinimums(string $source): array
{
    $values = [];
    $tokens = token_get_all($source);
    $source = '';
    foreach ($tokens as $token) {
        $source .= is_string($token) ? $token : (in_array($token[0], [T_COMMENT, T_DOC_COMMENT], true) ? ' ' : $token[1]);
    }
    foreach (['xoops', 'php'] as $type) {
        $pattern = '~[\'"]min_' . $type . '[\'"]\s*(?:\]\s*=|=>)\s*[\'"](\d+\.\d+(?:\.\d+){0,2})(?:-[a-zA-Z0-9. ]+)?[\'"]\s*(?=[;,\]])~';
        if (1 === preg_match_all($pattern, $source, $matches)) {
            $values[$type] = $matches[1][0];
        }
    }

    return $values;
}

/**
 * @param array<string,string> $minimums
 * @return list<string>
 */
function moduleRequirementErrors(array $minimums, string $xoops, string $php): array
{
    $errors = [];
    $core = $minimums['xoops'] ?? '?';
    if ($core !== $xoops && strpos($core, $xoops . '.') !== 0) {
        $errors[] = "min_xoops=$core, expected $xoops";
    }
    $runtime = $minimums['php'] ?? '?';
    if (array_pad(explode('.', $runtime), 3, '0') !== array_pad(explode('.', $php), 3, '0')) {
        $errors[] = "min_php=$runtime, expected $php";
    }

    return $errors;
}
