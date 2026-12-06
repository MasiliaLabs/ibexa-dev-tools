<?php

declare(strict_types=1);

namespace Masilia\DevTools\KitImports;

use FilesystemIterator;
use Generator;
use RecursiveCallbackFilterIterator;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use SplFileInfo;

/**
 * Finds the imports of `masilia/ibexa-admin-kit` that go round its public entry points.
 *
 * A package imports the kit from `@masilia-admin-kit` (components and hooks), `@masilia-admin-kit/lib` (what is not React),
 * `@masilia-admin-kit/ids`, `@masilia-admin-kit/testing` and, in SCSS, `@masilia-admin-kit/styles`: those are what the kit promises.
 * Any other path (`@masilia-admin-kit/Table`, `@masilia-admin-kit/internal/sort`) reaches into the files of the kit and may move in any release.
 */
final class ImportChecker
{
    /** What a package may import. */
    public const array ENTRY_POINTS = [
        '@masilia-admin-kit',
        '@masilia-admin-kit/lib',
        '@masilia-admin-kit/ids',
        '@masilia-admin-kit/testing',
        '@masilia-admin-kit/styles',
    ];

    private const array EXTENSIONS = ['ts', 'tsx', 'js', 'jsx', 'mjs', 'cjs', 'scss'];

    private const array SKIPPED_DIRECTORIES = ['node_modules', 'vendor', '.git'];

    /**
     * The imports of $source that are not an entry point.
     *
     * Only a specifier between quotes counts: a comment that names a path is not an import. A specifier that ends with a slash is
     * a prefix (the alias of a resolver), not an import.
     *
     * @return list<array{line: int, specifier: string}>
     */
    public function findInSource(string $source): array
    {
        $found = [];
        foreach (explode("\n", $source) as $index => $line) {
            if (1 > preg_match_all('#[\'"](@masilia-admin-kit(?:/[^\'"\s]*)?)[\'"]#', $line, $matches)) {
                continue;
            }
            foreach ($matches[1] as $specifier) {
                if (!str_ends_with($specifier, '/') && !\in_array($specifier, self::ENTRY_POINTS, true)) {
                    $found[] = ['line' => $index + 1, 'specifier' => $specifier];
                }
            }
        }

        return $found;
    }

    /**
     * The imports of the files under $paths (files, or folders that are read as a whole) that are not an entry point.
     *
     * @param list<string> $paths
     *
     * @return list<array{file: string, line: int, specifier: string}>
     */
    public function findInPaths(array $paths): array
    {
        $found = [];
        foreach ($paths as $path) {
            foreach ($this->files($path) as $file) {
                $source = file_get_contents($file);
                if (false === $source) {
                    continue;
                }
                foreach ($this->findInSource($source) as $import) {
                    $found[] = ['file' => $file, ...$import];
                }
            }
        }

        return $found;
    }

    /** @return Generator<string> */
    private function files(string $path): Generator
    {
        if (is_file($path)) {
            yield $path;

            return;
        }
        if (!is_dir($path)) {
            return;
        }
        $iterator = new RecursiveIteratorIterator(new RecursiveCallbackFilterIterator(
            new RecursiveDirectoryIterator($path, FilesystemIterator::SKIP_DOTS),
            static fn (SplFileInfo $entry): bool => !($entry->isDir() && \in_array($entry->getFilename(), self::SKIPPED_DIRECTORIES, true)),
        ));
        $files = [];
        foreach ($iterator as $entry) {
            if ($entry instanceof SplFileInfo && $entry->isFile() && \in_array($entry->getExtension(), self::EXTENSIONS, true)) {
                $files[] = $entry->getPathname();
            }
        }
        sort($files);

        yield from $files;
    }
}
