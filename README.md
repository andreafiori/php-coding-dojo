# PHP Code Dojo

Data structures, algorithms, design patterns and code kata implementations in
PHP, each with PHPUnit tests and documentation. Static analysis with PHPStan,
continuous integration on GitHub Actions.

## Requirements

- PHP >= 8.3 (CI also tests 8.4)
- Composer 2

## Installation

```sh
composer install
```

Verify the tooling is installed:

```sh
vendor/bin/phpunit --version
vendor/bin/phpstan --version
```

(On Windows with cmd.exe use `vendor\bin\phpunit --version`.)

## Composer scripts

| Script | Runs |
| --- | --- |
| `composer test` | `phpunit -c tests` |
| `composer testdox` | `phpunit -c tests --testdox` |
| `composer stan` | `phpstan analyse` |

## Testing

The PHPUnit configuration lives in `tests/phpunit.xml`:

```sh
vendor/bin/phpunit -c tests
```

Useful variants:

```sh
# run a single test file
vendor/bin/phpunit -c tests tests/code_katas/games/BowlingGameTest.php

# run tests matching a name
vendor/bin/phpunit -c tests --filter testWin

# verbose, human-readable output (flip testdox="true" in tests/phpunit.xml)
vendor/bin/phpunit -c tests --testdox
```

### Generating code coverage

Requires the Xdebug or pcov extension. With Xdebug:

```sh
vendor/bin/phpunit -c tests --coverage-html=coverage
```

Xdebug setup on Windows:

1. [Download Xdebug](https://xdebug.org/download) for your OS/PHP version.
2. Copy the dll into the `php\ext` directory and rename it to `php_xdebug.dll`.
3. In `php.ini`:

```ini
output_buffering = Off

[xdebug]
zend_extension = xdebug
xdebug.mode = debug,coverage
xdebug.start_with_request = trigger
```

### Reading test output

PHPUnit prints one character per test:

| Char | Meaning |
| --- | --- |
| `.` | passed, no issues |
| `F` | an assertion failed |
| `E` | an error occurred while running the test |
| `W` | the test triggered a warning |
| `D` | the test triggered a deprecation |
| `N` | the test triggered a notice |
| `I` | test marked incomplete |
| `S` | test was skipped |
| `R` | test considered risky |

## Static analysis

PHPStan runs at level 5 over `src/` and `tests/` (see `phpstan.neon`).
Historical errors are tracked in the generated `phpstan-baseline.neon`:

```sh
composer stan
```

Regenerate the baseline only when errors have been fixed or intentionally
accepted:

```sh
vendor/bin/phpstan analyse --generate-baseline
```

## Continuous integration

`.github/workflows/ci.yml` runs on every push to `master` and on pull
requests: it validates `composer.json`, installs dependencies, runs the
PHPUnit suite and PHPStan on a PHP 8.3 / 8.4 matrix.

## Project structure

```
src/
  algorithms/       math, strings, search, graph
  code_katas/       bowling, tennis, mastermind, ...
  codility/         one folder per Codility lesson (brief + solution)
  data_structures/  closure, ...
  design_patterns/  behavioral, creational, structural, concurrency, uml
tests/              mirrors src/, same folder structure
  phpunit.xml       PHPUnit configuration
docs/               kata write-ups (leap years, string calculator, games)
notes/              exercise notes
phpstan.neon        PHPStan configuration (level 5)
phpstan-baseline.neon  generated PHPStan baseline
.editorconfig        editor settings (utf-8, LF, 4-space indent)
.github/workflows/  CI pipeline
```

## Resources

- [PHPUnit](https://phpunit.de)
- [PHPStan](https://phpstan.org)
- [CodeKata.com](http://codekata.com)
- [Coding Dojo kata catalogue](http://codingdojo.org/KataCatalogue/)
- [Codility](https://www.codility.com)
- [Data structures](https://en.wikipedia.org/wiki/Data_structure)
- [Algorithms](https://en.wikipedia.org/wiki/Algorithm)