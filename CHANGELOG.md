# Changelog

All notable changes to `masilia/ibexa-dev-tools` are documented here. The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/) and the project uses [Semantic Versioning](https://semver.org/) (before 1.0, a minor version may contain breaking changes).

## [Unreleased]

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

[0.1.0]: https://github.com/MasiliaLabs/ibexa-dev-tools/releases/tag/0.1.0
[0.1.1]: https://github.com/MasiliaLabs/ibexa-dev-tools/releases/tag/0.1.1
[0.1.2]: https://github.com/MasiliaLabs/ibexa-dev-tools/releases/tag/0.1.2
[0.2.0]: https://github.com/MasiliaLabs/ibexa-dev-tools/releases/tag/0.2.0
[0.2.1]: https://github.com/MasiliaLabs/ibexa-dev-tools/releases/tag/0.2.1
