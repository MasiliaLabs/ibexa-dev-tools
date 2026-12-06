# Contributing to masilia/ibexa-dev-tools

Thank you for taking the time to contribute. Bug reports, ideas and pull requests are welcome.

## Reporting a bug or asking for a feature

Open an [issue](https://github.com/MasiliaLabs/ibexa-dev-tools/issues/new) and give the version of the package, what you ran, what you expected and what happened. Security problems go through the [security policy](SECURITY.md), never through a public issue.

## Working on the code

```bash
git clone https://github.com/MasiliaLabs/ibexa-dev-tools.git
cd ibexa-dev-tools
composer install
```

Before you open a pull request, run what the continuous integration runs:

```bash
vendor/bin/phpunit
vendor/bin/phpstan analyse --memory-limit=2G --no-progress
vendor/bin/php-cs-fixer fix --dry-run --diff
vendor/bin/rector process --dry-run --no-progress-bar
```

The fixtures of the tests of the PHPStan rules (`tests/PhpStan/data`) are code that is wrong on purpose: the style tools leave them alone.

## Pull requests

- Target the `main` branch and keep the change focused on one thing.
- Add or update the tests that cover it.
- Describe what changes for the packages that use it, and update the `CHANGELOG.md` (the `Unreleased` section).
- Commit messages start with `feat:`, `fix:`, `refactor:`, `docs:`, `ci:` or `chore:`.

By contributing you agree that your contribution is released under the [MIT license](LICENSE) of the project.

## Versioning and maintenance

- **Semantic Versioning.** Releases are `MAJOR.MINOR.PATCH`. Every package of the family pins a **tag** of this one (`^1.0`, and `@1.x.y` for the workflows), so what is released here reaches a package only when that package moves.
- **What the promise covers.** `CsFixerConfig`, `RectorConfig`, `KitImports\ImportChecker`, the PHPStan rules (class and identifier), the files of `config/`, `bin/masilia-check-kit-imports`, the inputs and the jobs of the reusable workflows. A new rule, or a stricter one, is a minor version; removing or renaming any of the above is a major one.
- **Supported versions.** Fixes go to the latest minor version only (see [SECURITY.md](SECURITY.md)).
- **Releasing** (maintainers): the `Unreleased` section of the CHANGELOG becomes the new version with its date, then an annotated tag is pushed; the *Release* workflow publishes the GitHub release from the CHANGELOG, and Packagist picks the tag up by itself.
