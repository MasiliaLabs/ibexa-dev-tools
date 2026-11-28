# Changelog

All notable changes to `masilia/ibexa-dev-tools` are documented here. The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/) and the project uses [Semantic Versioning](https://semver.org/) (before 1.0, a minor version may contain breaking changes).

## [Unreleased]

### Added
- `config/phpstan.neon`: level 8, bleeding edge and the strict rules, shared by the Masilia packages.
- The PHPStan rule `masilia.noSudoInRequestLayer`: `Repository::sudo()` is refused in the namespaces `Controller` and `Templating`.
- `CsFixerConfig::create()` and `RectorConfig::create()`: the PHP CS Fixer (`@Symfony`, `@PHP83Migration`) and Rector (PHP 8.3, Symfony and Doctrine attributes) presets of the packages.
