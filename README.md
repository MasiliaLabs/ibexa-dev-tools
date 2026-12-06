# masilia/ibexa-dev-tools

The quality tooling that the [Masilia](https://github.com/MasiliaLabs) packages for Ibexa share: one PHPStan configuration with two rules, the PHP CS Fixer and Rector presets, the check of the imports of the admin kit, and the reusable GitHub workflows (CI and release). A package uses it as a **development** dependency; nothing of it ships to a project.

## Install

```bash
composer require --dev masilia/ibexa-dev-tools
```

Requires PHP 8.3 or later.

## PHPStan

`config/phpstan.neon`: level 8, the bleeding edge and the strict rules, plus the rule `masilia.noSudoInRequestLayer` (`Repository::sudo()` lifts the permission checks: it belongs to installers and scanners, never to the namespaces `Controller` and `Templating`).

```neon
# phpstan.neon.dist
includes:
    - vendor/masilia/ibexa-dev-tools/config/phpstan.neon
    - vendor/masilia/ibexa-dev-tools/config/layers.neon   # when the package imports no class of another Masilia package

parameters:
    paths:
        - src
```

`config/layers.neon` adds the rule `masilia.otherPackageInternals`: a package uses another one through its contracts (`Masilia\Contracts\<Package>`) only, never through the classes of its library (`Masilia\<Package>`) or of its bundle (`Masilia\Bundle\<Package>`).

## PHP CS Fixer and Rector

```php
// .php-cs-fixer.dist.php
return Masilia\DevTools\CsFixerConfig::create(__DIR__);

// rector.php
return Masilia\DevTools\RectorConfig::create(__DIR__);
```

Both read `src` and `tests`; the third argument of `create()` takes the folders (`directories:`), and `exclude:` the paths that they do not touch (a fixture that is wrong on purpose, a fallback that Rector would "modernize" and break). The style is `@Symfony` and `@PHP83Migration`; Rector applies the PHP 8.3 set, the attributes of Symfony and Doctrine, and the rules of the versions of Symfony, Doctrine and PHPUnit that `composer.json` says. It leaves alone what changes the behaviour: turning an event subscriber into an attribute, or an array callable into a closure.

## Imports of the admin kit

The TypeScript of the admin pages imports [`masilia/ibexa-admin-kit`](https://github.com/MasiliaLabs/ibexa-admin-kit) from its public entry points only: `@masilia-admin-kit`, `@masilia-admin-kit/lib`, `@masilia-admin-kit/ids`, `@masilia-admin-kit/testing` and, in SCSS, `@masilia-admin-kit/styles`. Any other path reaches into the files of the kit, which may move in any release.

```bash
vendor/bin/masilia-check-kit-imports        # reads src; or give the folders: vendor/bin/masilia-check-kit-imports src assets
```

It prints each import that goes round the entry points (file, line, path) and fails when there is one.

## GitHub workflows

Reusable workflows, called from a package and pinned to a **tag** of this package (never `@main`: a change here would change the CI of every package at once).

```yaml
# .github/workflows/ci.yml
jobs:
    php:
        uses: MasiliaLabs/ibexa-dev-tools/.github/workflows/php.yml@1.0.0
        with:
            extensions: curl, dom, gd, intl, pdo_mysql, sodium, xsl
```

`php.yml`: `composer validate --strict`, `composer audit` (a vulnerability fails the build, an abandoned package is reported), PHPUnit and PHPStan on PHP 8.3 and 8.4 with the newest dependencies and on PHP 8.3 with the **oldest** ones that the constraints allow (`--prefer-lowest`: it proves that the lower bounds of `composer.json` are true); CS Fixer and Rector, with the newest dependencies, when the package has `.php-cs-fixer.dist.php` and `rector.php`.

```yaml
# .github/workflows/release.yml
name: Release
on:
    push:
        tags: ['[0-9]*']
permissions:
    contents: write
jobs:
    release:
        uses: MasiliaLabs/ibexa-dev-tools/.github/workflows/release.yml@1.0.0
```

`release.yml`: creates the GitHub release from the section of the `CHANGELOG.md` for the tag (a version with a hyphen, `1.0.0-rc.1`, is a pre-release), refuses a release whose CHANGELOG marks a change as breaking (a bold `Breaking:` at the start of the line) without a section for it in `UPGRADE.md`, and compares the tag with the previous version (`roave/backward-compatibility-check`). A break **stops** the release when the version does not allow it (a patch, or a minor from 1.0 on); a new major, a minor before 1.0 and a pre-release may break, and the report is then information. What the report says about a class that the new version marks `@internal` (the package's way of saying what its API is: the contracts, the configuration, the commands, the routes) is left out: such a class is not API, and marking one is a change to the declaration, not a break.

## Versions

[Semantic Versioning](https://semver.org/). What is promised: the classes and functions documented here (`CsFixerConfig`, `RectorConfig`, `ImportChecker`, the PHPStan rules and their identifiers), the files of `config/`, the script `bin/masilia-check-kit-imports`, the inputs and the jobs of the workflows. Raising a rule's strictness so that a package that passed no longer passes is a **minor** version (the packages pin a tag and choose when to move). See [CONTRIBUTING.md](CONTRIBUTING.md) and [CHANGELOG.md](CHANGELOG.md).

## Support

[Issues](https://github.com/MasiliaLabs/ibexa-dev-tools/issues) · [Security policy](SECURITY.md) · MIT license.
