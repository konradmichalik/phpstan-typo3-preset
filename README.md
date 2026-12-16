<div align="center">

![icon](icon.png)

# TYPO3 PHPStan Preset

</div>

This package provides a basic TYPO3 [PHPStan](https://phpstan.org/) configuration.

> [!IMPORTANT]
> This package is intended for use in my personal projects only. It is not designed for general use.

## ✨ Features

- **TYPO3 rule sets**: TYPO3 types, strict rules, deprecation rules, type coverage and cognitive complexity limits in one preset
- **Disallowed calls**: debug output, system clock reads, `json_decode()` without `JSON_THROW_ON_ERROR` and `header()` on top of the spaze lists, plus the superglobals
- **ergebnis rules in opt-in mode**: new releases do not enable rules silently
- **Exception codes**: unique codes through `konradmichalik/phpstan-exception-codes`

## 🔥 Installation

[![Packagist](https://img.shields.io/packagist/v/konradmichalik/phpstan-typo3-preset?label=version&logo=packagist)](https://packagist.org/packages/konradmichalik/phpstan-typo3-preset)
[![Packagist Downloads](https://img.shields.io/packagist/dt/konradmichalik/phpstan-typo3-preset?color=brightgreen)](https://packagist.org/packages/konradmichalik/phpstan-typo3-preset)

```bash
composer require konradmichalik/phpstan-typo3-preset --dev
```

Upgrade notes per version are in the [changelog](https://github.com/konradmichalik/phpstan-typo3-preset/blob/main/CHANGELOG.md).

## 🚀 Quick start

With [`phpstan/extension-installer`](https://github.com/phpstan/extension-installer) the preset is active right after the installation; PHPStan still needs a level and the paths to analyse. A method that calls `var_dump()` and `json_decode()` without the flag is reported like this:

```text
$ vendor/bin/phpstan analyse --level 8 Classes
 ------ ----------------------------------------------------------------------
  Line   ImportService.php
 ------ ----------------------------------------------------------------------
  14     Calling var_dump() is forbidden, Use logging instead or remove if it
         was for debugging purposes.
         🪪  disallowed.function
  16     Calling json_decode() is forbidden, Pass JSON_THROW_ON_ERROR,
         otherwise a parse error is indistinguishable from the literal null.
         🪪  disallowed.function
 ------ ----------------------------------------------------------------------
```

## ⚡ Usage

### Manual setup

Without `phpstan/extension-installer`, include the preset yourself. With the installer, the [base configuration](extension.neon) is included automatically.

```yaml
# phpstan.neon

includes:
  - %rootDir%/../../konradmichalik/phpstan-typo3-preset/phpstan.neon.dist

parameters:
  level: 8

  paths:
    - Classes
    - Configuration
    - Resources
    - Tests/Unit

  excludePaths:
    - .Build (?)
```

### Included rule sets

| Package | Configuration |
|---------|---------------|
| [`saschaegerer/phpstan-typo3`](https://github.com/sascha-egerer/phpstan-typo3) | TYPO3 types. The request attribute mapping additionally covers the backend attribute `route` |
| [`phpstan/phpstan-strict-rules`](https://github.com/phpstan/phpstan-strict-rules) | All rules except `disallowedShortTernary` |
| [`phpstan/phpstan-deprecation-rules`](https://github.com/phpstan/phpstan-deprecation-rules) | All rules |
| [`spaze/phpstan-disallowed-calls`](https://github.com/spaze/phpstan-disallowed-calls) | The dangerous, execution, insecure and loose call lists, plus the preset rules below |
| [`tomasvotruba/type-coverage`](https://github.com/TomasVotruba/type-coverage) | `return: 100`, `param: 95`, `property: 95`, `constant: 0` (typed constants need PHP 8.3) |
| [`tomasvotruba/cognitive-complexity`](https://github.com/TomasVotruba/cognitive-complexity) | `class: 40`, `function: 10` |
| [`tomasvotruba/type-coverage`](https://github.com/TomasVotruba/type-coverage) (bundled type-perfect rules) | `no_mixed_property`, `no_mixed_caller`, `null_over_false`, `narrow_param`, `narrow_return` |
| [`ergebnis/phpstan-rules`](https://github.com/ergebnis/phpstan-rules) | Opt-in, see [below](#ergebnisphpstan-rules) |
| [`konradmichalik/phpstan-exception-codes`](https://github.com/konradmichalik/phpstan-exception-codes) | Every `throw` needs a unique code between `1000000000` and `2147483647` |

The preset disallows these calls in addition to the spaze lists:

- Debug calls: `var_dump()`, `dump()`, `dd()`, `xdebug_break()`, `debug()`, `DebuggerUtility::var_dump()`, `DebugUtility::debug()`, `VarDumper::dump()`
- System clock reads: `time()`, `date()` without a timestamp and `new DateTimeImmutable()` without argument or with `'now'`. Read the date aspect instead, so `#[FreezeTime]` from `konradmichalik/ttt` works in tests. Not covered: mutable `DateTime`. Files under a `Tests` directory are exempt, the named argument `timezone:` without a time string, relative strings such as `'today'` and other clock readers like `strtotime('now')` or `date_create()`
- `json_decode()` without `JSON_THROW_ON_ERROR`. The flag has to be passed positionally as fourth argument, a named `flags:` argument is not recognised. Files under a `Tests` directory are exempt
- `header()` and the superglobals `$_GET`, `$_POST`, `$_FILES`, `$_SERVER`, `$_REQUEST`, `$_COOKIE` (use the PSR-7 API instead)

Inline ignores need a reason: `@phpstan-ignore <identifier> (reason)`. PHPStan reports ignores without one (`reportIgnoresWithoutComments`).

#### ergebnis/phpstan-rules

The preset runs [`ergebnis/phpstan-rules`](https://github.com/ergebnis/phpstan-rules) in opt-in mode (`allRules: false`), so new ergebnis releases do not enable rules silently.

Enabled rules: `declareStrictTypes`, `finalInAbstractClass`, `invokeParentHookMethod`, `noAssignByReference`, `noCompact`, `noErrorSuppression`, `noEval`, `noReturnByReference`, `noSwitch`, `privateInFinalClass`.

Deliberately disabled rules:

| Rule | Reason |
|------|--------|
| `final`, `noExtends` | TYPO3 APIs are inheritance based |
| `noIsset` | Too restrictive for array access on TYPO3 configuration and TCA |
| `noNullableReturnTypeDeclaration`, `noParameterWithNullableTypeDeclaration`, `noParameterWithNullDefaultValue` | Nullable types are part of many TYPO3 and Symfony APIs |
| `noParameterWithContainerTypeDeclaration` | Not relevant for TYPO3 extensions |
| `noNamedArgument` | Attribute APIs (`#[AsEventListener]`, Symfony `#[Route]`) and TYPO3 DTOs rely on named arguments |
| `noConstructorParameterWithDefaultValue` | Conflicts with optional services in Symfony DI and with value objects |
| `noParameterPassedByReference` | Signatures are dictated by TYPO3 (DataHandler hooks, `itemsProcFunc`, `userFunc`) |
| `testCaseWithSuffix` | Crashes PHPStan in projects without `phpunit/phpunit`, because the rule looks up `PHPUnit\Framework\TestCase` without checking that it exists ([#38](https://github.com/konradmichalik/phpstan-typo3-preset/issues/38)). Enable it only in projects that have PHPUnit installed |
| `noPhpstanIgnore` | Reported as non-ignorable and applied inconsistently. Inline `@phpstan-ignore <identifier> (reason)` keeps the reason next to the code |

Enable any of them in your project configuration if needed:

```yaml
parameters:
  ergebnis:
    noIsset:
      enabled: true
```

### Typical overrides

Ignore a rule for a single file per identifier and path, and keep the reason next to it:

```yaml
parameters:
  ignoreErrors:
    # Methods of this abstract class are overridden by the concrete widgets
    -
      identifier: ergebnis.finalInAbstractClass
      path: Classes/Widgets/AbstractWidget.php
```

Map custom request attributes. The entries merge with the defaults of `saschaegerer/phpstan-typo3`:

```yaml
parameters:
  typo3:
    requestGetAttributeMapping:
      myAttribute: Vendor\Extension\Domain\Model\MyAttribute
```

Extensions supporting several TYPO3 majors run into ignores that only match one version. Allow unmatched ignores in that case:

```yaml
parameters:
  reportUnmatchedIgnoredErrors: false
```

### Optional: dead code

Dead code detection is not part of the preset. It needs the whole project in scope and reports the public API of packages as unused, so it only fits site packages and extensions without a public API. Add [`konradmichalik/phpstan-typo3-dead-code`](https://github.com/konradmichalik/phpstan-typo3-dead-code) where it applies:

```bash
composer require --dev konradmichalik/phpstan-typo3-dead-code
```

With `phpstan/extension-installer` it is included automatically. Add `Configuration` and the `ext_*.php` files to `parameters.paths`, so the detector sees the entry points registered there.

## 🧑‍💻 Contributing

Please have a look at [`CONTRIBUTING.md`](CONTRIBUTING.md).

## 💎 Credits

This project is partly based on the best practices of [tea](https://github.com/TYPO3BestPractices/tea) extension.

## ⭐ License

This project is licensed under [GNU General Public License 3.0 (or later)](LICENSE).
