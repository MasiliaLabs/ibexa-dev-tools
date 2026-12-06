<?php

declare(strict_types=1);

namespace Masilia\DevTools\Tests\KitImports;

use Masilia\DevTools\KitImports\ImportChecker;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class ImportCheckerTest extends TestCase
{
    /** @return iterable<string, array{string}> */
    public static function allowed(): iterable
    {
        yield 'components' => ["import { Table } from '@masilia-admin-kit';"];
        yield 'lib' => ['import { createHttp } from "@masilia-admin-kit/lib";'];
        yield 'ids' => ["import { Button } from '@masilia-admin-kit/ids';"];
        yield 'testing' => ["import { fakeFetch } from '@masilia-admin-kit/testing';"];
        yield 'styles' => ["@use '@masilia-admin-kit/styles';"];
        yield 'a comment that names a path' => ['// the components are the kit\'s (@masilia-admin-kit/kit)'];
        yield 'a prefix of a resolver' => ["const ALIAS = '@masilia-admin-kit/';"];
    }

    #[DataProvider('allowed')]
    public function testAnEntryPointIsAllowed(string $source): void
    {
        self::assertSame([], (new ImportChecker())->findInSource($source));
    }

    /** @return iterable<string, array{string, string}> */
    public static function refused(): iterable
    {
        yield 'a component file' => ["import { Table } from '@masilia-admin-kit/Table';", '@masilia-admin-kit/Table'];
        yield 'an internal module' => ["import { sort } from '@masilia-admin-kit/internal/sort';", '@masilia-admin-kit/internal/sort'];
        yield 'the old stylesheet' => ["@use '@masilia-admin-kit/kit';", '@masilia-admin-kit/kit'];
        yield 'a dynamic import' => ["const m = await import('@masilia-admin-kit/http');", '@masilia-admin-kit/http'];
    }

    #[DataProvider('refused')]
    public function testAnyOtherPathIsRefused(string $source, string $specifier): void
    {
        self::assertSame([['line' => 1, 'specifier' => $specifier]], (new ImportChecker())->findInSource($source));
    }

    public function testTheLineOfEachImportIsReported(): void
    {
        $source = "import a from '@masilia-admin-kit';\n\nimport b from '@masilia-admin-kit/Dialog';\n";

        self::assertSame([['line' => 3, 'specifier' => '@masilia-admin-kit/Dialog']], (new ImportChecker())->findInSource($source));
    }

    public function testAFolderIsReadWithoutItsDependencies(): void
    {
        $root = sys_get_temp_dir().'/masilia-kit-imports-'.bin2hex(random_bytes(4));
        mkdir($root.'/admin', 0o777, true);
        mkdir($root.'/node_modules/x', 0o777, true);
        file_put_contents($root.'/admin/Page.tsx', "import { Table } from '@masilia-admin-kit/Table';\n");
        file_put_contents($root.'/admin/Fine.ts', "import { Table } from '@masilia-admin-kit';\n");
        file_put_contents($root.'/admin/notes.md', "'@masilia-admin-kit/Table'\n");
        file_put_contents($root.'/node_modules/x/index.js', "import '@masilia-admin-kit/Table';\n");

        try {
            $found = (new ImportChecker())->findInPaths([$root]);
        } finally {
            unlink($root.'/node_modules/x/index.js');
            unlink($root.'/admin/notes.md');
            unlink($root.'/admin/Fine.ts');
            unlink($root.'/admin/Page.tsx');
            rmdir($root.'/node_modules/x');
            rmdir($root.'/node_modules');
            rmdir($root.'/admin');
            rmdir($root);
        }

        self::assertSame([['file' => $root.'/admin/Page.tsx', 'line' => 1, 'specifier' => '@masilia-admin-kit/Table']], $found);
    }

    public function testAMissingPathFindsNothing(): void
    {
        self::assertSame([], (new ImportChecker())->findInPaths(['/does/not/exist']));
    }
}
