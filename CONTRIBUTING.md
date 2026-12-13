# Contributing

Thanks for considering a contribution to the TYPO3 PHPStan preset. This page lists the commands you need.

## Requirements

- PHP 8.2 or higher
- [Composer](https://getcomposer.org/)

## Preparation

```bash
git clone https://github.com/konradmichalik/phpstan-typo3-preset.git
cd phpstan-typo3-preset
composer install
```

## Run linters

```bash
composer lint   # composer normalize (dry run) and editorconfig
composer fix    # apply both
```

## Run tests

`composer test` analyses the fixture extension in `tests/Fixture` with `tests/phpstan.neon` and fails when the reported errors differ from `tests/expected-errors.json`.

```bash
composer test
composer test:update   # after a deliberate rule change: rewrite the snapshot, then review its diff
```

## Submit a pull request

1. Create a branch from `main`.
1. Commit with `<type>: <description>`, where the type is one of `feat`, `fix`, `refactor`, `docs`, `test`, `chore`, `perf`, `ci`.
1. Add upgrade notes for a behaviour change to `CHANGELOG.md`.
1. Open the pull request against `main`.

GitHub Actions runs `composer validate --strict`, `composer lint` and `composer test` on PHP 8.2 to 8.6 with lowest and highest dependencies, plus the documentation check.

When behaviour changes, update the affected documentation in the same pull request.
