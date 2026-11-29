<?php

declare(strict_types=1);

namespace Masilia\DevTools;

use PhpCsFixer\Config;
use PhpCsFixer\ConfigInterface;
use PhpCsFixer\Finder;

/** The coding style of the Masilia packages. From a package: `return Masilia\DevTools\CsFixerConfig::create(__DIR__);` in its `.php-cs-fixer.dist.php`. */
final class CsFixerConfig
{
    /**
     * @param list<string> $directories relative to $root
     * @param list<string> $exclude     paths, relative to $root, that are not touched (the fixtures of a test, say)
     */
    public static function create(string $root, array $directories = ['src', 'tests'], array $exclude = []): ConfigInterface
    {
        $paths = array_values(array_filter(
            array_map(static fn (string $directory): string => $root.'/'.$directory, $directories),
            is_dir(...),
        ));

        return (new Config())
            ->setRiskyAllowed(true)
            ->setRules([
                '@Symfony' => true,
                '@PHP83Migration' => true,
                'declare_strict_types' => true,
                'yoda_style' => false,
                'phpdoc_summary' => false,
                'phpdoc_to_comment' => false,
                'single_line_throw' => false,
                'global_namespace_import' => ['import_classes' => true, 'import_constants' => false, 'import_functions' => false],
            ])
            ->setFinder((new Finder())->in($paths)->notPath(array_map(static fn (string $path): string => preg_replace('#^(?:src|tests)/#', '', $path) ?? $path, $exclude)));
    }
}
