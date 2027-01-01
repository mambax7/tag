<?php

declare(strict_types=1);

/**
 * PHP-CS-Fixer configuration — XOOPS module DevOps baseline.
 *
 * Single source of truth for code style across all XOOPS modules.
 * (StyleCI and Pint are intentionally NOT used; CS-Fixer is the one engine.)
 *
 * Overlay version: 1.5.0
 * xoops-overlay:profile=27x
 *
 * @see https://cs.symfony.com
 */

$finder = (new PhpCsFixer\Finder())
    ->in(__DIR__)
    ->exclude(['vendor', '.build', 'node_modules', 'templates_c', 'assets', 'language', 'templates', 'common'])
    ->name('*.php')
    ->ignoreDotFiles(true)
    ->ignoreVCS(true);

return (new PhpCsFixer\Config())
    ->setRiskyAllowed(false)
    ->setRules([
        '@PSR12'                       => true,
        // XOOPS house style: keep `<?php declare(strict_types=1);` on ONE line.
        // PSR-12 would split it; disabling these two opening-tag rules preserves the
        // one-liner. Strict typing is a separate migration.
        'blank_line_after_opening_tag' => false,
        'linebreak_after_opening_tag'  => false,
        'array_syntax'                 => ['syntax' => 'short'],
        // Aligned = and => stay as they are. Both ways are fine.
        'binary_operator_spaces'       => ['default' => 'at_least_single_space'],
        // fn() without a space, function () with one: the way of PER, the successor of PSR-12
        'function_declaration'         => ['closure_fn_spacing' => 'none'],
        'blank_line_before_statement'  => ['statements' => ['break', 'continue', 'declare', 'return', 'throw', 'try']],
        'cast_spaces'                  => ['space' => 'single'],
        'class_attributes_separation'  => ['elements' => ['method' => 'one']],
        'concat_space'                 => ['spacing' => 'one'],
        'declare_strict_types'         => false,
        'method_argument_space'        => ['on_multiline' => 'ensure_fully_multiline'],
        'no_unused_imports'            => true,
        'ordered_imports'              => ['sort_algorithm' => 'alpha'],
        'phpdoc_scalar'                => true,
        'phpdoc_single_line_var_spacing' => true,
        'phpdoc_var_without_name'      => true,
        'single_quote'                 => true,
        'single_trait_insert_per_statement' => true,
        'trailing_comma_in_multiline'  => true,
        // !$x and ! $x are both fine
        'unary_operator_spaces'        => ['only_dec_inc' => true],
    ])
    ->setFinder($finder);
