# Changelog

All notable changes to `masilia/ibexa-dev-tools` are documented here. The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/) and the project uses [Semantic Versioning](https://semver.org/).

## [Unreleased]

## [1.0.7] - 2026-12-15

### Fixed
- The *Compatibility with the previous version* job of `release.yml` runs on PHP 8.4: the latest `roave/backward-compatibility-check` (8.27) requires PHP `~8.4 || ~8.5`, so on 8.3 Composer fell back to old releases that cannot be installed (or that `azjezz/psl` advisories block) and the job failed on every release (seen on `ibexa-blocks` 0.15.0). The packages still run their own tests on PHP 8.3.

## [1.0.6] - 2026-12-11

### Fixed
- Both workflows now ignore **ten** advisories of `api-platform/core` 4.1 instead of eight: Packagist added `PKSA-8kfs-m8zw-ggzs` (CVE-2026-54164) and `PKSA-3ncz-km6v-5vjr` (CVE-2026-49858) for the line that `ibexa/rest` pins, and Composer refused to resolve again. Still only these IDs, only on the runner; any other advisory fails the build.

## [1.0.5] - 2026-12-11

### Fixed
- The comparison with the previous version (`release.yml`) resolves again: `roave/backward-compatibility-check` runs its own `composer update` and ignored `COMPOSER_NO_SECURITY_BLOCKING`, so the release of every package that depends on `ibexa/rest` failed on the `api-platform/core` advisories.
- Both workflows now ignore **only the eight advisories** of `api-platform/core` 4.1 (the line that `ibexa/rest` pins; the fixes are in 4.3.22, 4.4.11 and 5.0.11) with `policy.advisories.ignore-id`, set in the global `config.json` of the runner. This replaces `COMPOSER_NO_SECURITY_BLOCKING` and the non-fatal audit of 1.0.4: **`composer audit` fails the build again** for any other advisory, and the eight are still listed as ignored in its output. Remove the step when `ibexa/rest` allows a fixed `api-platform/core`.
 - 2026-12-11

### Fixed
- `php.yml` resolves again: `ibexa/rest` (so every package that needs it) requires `api-platform/core ~4.1.18`, and all the versions it accepts are now covered by security advisories, so Composer refused to install anything (`COMPOSER_NO_SECURITY_BLOCKING=1` on the job). **The audit step is no longer fatal** (`continue-on-error`) for the same reason: it reports the advisories and the build goes on. Both are to be reverted when Ibexa moves to a version of `api-platform/core` without advisories.

## [1.0.3] - 2026-12-06

### Fixed
- The comparison with the previous version leaves out the changes on a class that the new version marks `@internal`: such a class is not API, and `roave/backward-compatibility-check` reported each class that a package had just marked `@internal` (243 changes for `masilia/ibexa-ai` 3.1.0, a minor) and the removals on it as breaks, which stopped a release that changes nothing of the contracts. What is left of the report still decides: a change on a contract, or on a class that is not `@internal`, stops a patch or a minor from 1.0 on.

## [1.0.2] - 2026-12-06

### Fixed
- The check of `UPGRADE.md` looks for the section of the minor version (`1.0`) also when the tag is a pre-release (`1.0.0-rc.3` made it look for `1.0.0-rc`).
- The comparison with the previous version is not run on this package itself: PHPStan is a phar, so the check cannot read the classes of the PHPStan rules and reports them as broken (it stopped the release workflow of 1.0.1, whose GitHub release was made).

## [1.0.1] - 2026-12-06

### Fixed
- The check of `UPGRADE.md` in the release workflow reacts to the bold marker that the CHANGELOGs use for a breaking change, not to the word anywhere in the notes: the notes of 1.0.0 describe the check, and it stopped their own release (the tag exists; the GitHub release of 1.0.0 is created by hand with the same notes).

## [1.0.0] - 2026-12-06

First stable version: what the README and CONTRIBUTING list as the public surface is now covered by Semantic Versioning (`CsFixerConfig`, `RectorConfig`, `KitImports\ImportChecker`, the PHPStan rules and their identifiers, `config/`, `bin/masilia-check-kit-imports`, the inputs and jobs of the workflows).

### Added
- `bin/masilia-check-kit-imports` and `KitImports\ImportChecker`: refuse the imports of `masilia/ibexa-admin-kit` that are not one of its entry points (`@masilia-admin-kit`, `/lib`, `/ids`, `/testing`, and `/styles` in SCSS).
- The reusable workflow `.github/workflows/release.yml`: the GitHub release from the CHANGELOG (a version with a hyphen is a pre-release), the check that a *Breaking* release has its section in `UPGRADE.md`, and the comparison with the previous version (`roave/backward-compatibility-check`) that **stops** the release when the version does not allow a break (a patch, a minor from 1.0 on); a new major, a minor before 1.0 and a pre-release may break.
- README, CONTRIBUTING and SECURITY; the `support` links of `composer.json`.

### Changed
- Requires `php: ^8.3` (it was `>=8.3`, which also accepted versions that were not tested).
- The workflows are called from a **tag** of this package (`@1.0.0`), not from `main`.

## [0.2.1] - 2026-11-29

### Changed
- `CsFixerConfig::create()` and `RectorConfig::create()` take the paths that they do not touch (`exclude:`): the fixtures of a test are code that is wrong on purpose. 0.2.0 shipped with a fixture that the style tools had cleaned, so that its test of the rule failed; the rule is the same.

## [0.2.0] - 2026-11-29

### Added
- `config/layers.neon` and the PHPStan rule `masilia.otherPackageInternals`: a Masilia package uses another one through its contracts (`Masilia\Contracts\<Package>`) only, never through the classes of its library (`Masilia\<Package>`) or of its bundle (`Masilia\Bundle\<Package>`). Opt-in: a package includes the file when it has no such import.

## [0.1.2] - 2026-11-29

### Changed
- The Rector preset leaves the array callables alone (`ArrayToFirstClassCallableRector`): `[$controller, 'action']` is not the same thing to the code that inspects a controller as a closure.

## [0.1.1] - 2026-11-29

### Changed
- The Rector preset leaves the subscribers of events alone (`EventSubscriberToAttributeRector`): turning one into `#[AsEventListener]` changes how the service is registered.

## [0.1.0] - 2026-11-28

### Added
- `config/phpstan.neon`: level 8, bleeding edge and the strict rules, shared by the Masilia packages.
- The reusable GitHub workflow `.github/workflows/php.yml`: validate, `composer audit` (vulnerabilities fail, abandoned packages are reported), PHPUnit, PHPStan, and `--prefer-lowest`; cs-fixer and rector run in the packages that have adopted the presets.
- The PHPStan rule `masilia.noSudoInRequestLayer`: `Repository::sudo()` is refused in the namespaces `Controller` and `Templating`.
- `CsFixerConfig::create()` and `RectorConfig::create()`: the PHP CS Fixer (`@Symfony`, `@PHP83Migration`) and Rector (PHP 8.3, Symfony and Doctrine attributes) presets of the packages.

[Unreleased]: https://github.com/MasiliaLabs/ibexa-dev-tools/compare/1.0.7...HEAD
[1.0.7]: https://github.com/MasiliaLabs/ibexa-dev-tools/compare/1.0.6...1.0.7
[1.0.6]: https://github.com/MasiliaLabs/ibexa-dev-tools/compare/1.0.5...1.0.6
[1.0.5]: https://github.com/MasiliaLabs/ibexa-dev-tools/compare/1.0.4...1.0.5
[1.0.4]: https://github.com/MasiliaLabs/ibexa-dev-tools/compare/1.0.3...1.0.4
[1.0.3]: https://github.com/MasiliaLabs/ibexa-dev-tools/compare/1.0.2...1.0.3
[1.0.2]: https://github.com/MasiliaLabs/ibexa-dev-tools/compare/1.0.1...1.0.2
[1.0.1]: https://github.com/MasiliaLabs/ibexa-dev-tools/compare/1.0.0...1.0.1
[1.0.0]: https://github.com/MasiliaLabs/ibexa-dev-tools/compare/0.2.1...1.0.0
[0.1.0]: https://github.com/MasiliaLabs/ibexa-dev-tools/releases/tag/0.1.0
[0.1.1]: https://github.com/MasiliaLabs/ibexa-dev-tools/releases/tag/0.1.1
[0.1.2]: https://github.com/MasiliaLabs/ibexa-dev-tools/releases/tag/0.1.2
[0.2.0]: https://github.com/MasiliaLabs/ibexa-dev-tools/releases/tag/0.2.0
[0.2.1]: https://github.com/MasiliaLabs/ibexa-dev-tools/releases/tag/0.2.1
