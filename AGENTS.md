# AGENTS.md

Guidance for AI coding agents (and humans) working in this repository.

## What this project is

A PHP code dojo: reference implementations of data structures, algorithms,
design patterns, code katas and Codility exercise solutions, each paired with
PHPUnit tests and markdown/PDF documentation. This is a learning catalogue —
prefer small, readable, idiomatic solutions over clever frameworks.

## Environment

- PHP >= 8.3 (enforced by `composer.json`; CI matrix runs 8.3 and 8.4)
- Composer 2
- PHPUnit 12 (installed under `vendor/`), Mockery for some tests
- PHPStan 2 for static analysis (level 5, config in `phpstan.neon`,
  historical errors tracked in `phpstan-baseline.neon`)

## Commands

| Task | Command |
| --- | --- |
| Install dependencies | `composer install` |
| Refresh autoloader | `composer dump-autoload` |
| Run all tests | `composer test` (or `vendor/bin/phpunit -c tests`) |
| Run all tests, testdox output | `composer testdox` |
| Run a single test file | `vendor/bin/phpunit -c tests tests/path/to/FileTest.php` |
| Run a single test method | `vendor/bin/phpunit -c tests --filter testMethodName` |
| Static analysis | `composer stan` (or `vendor/bin/phpstan analyse`) |
| Code coverage (HTML) | `vendor/bin/phpunit -c tests --coverage-html=coverage` (requires Xdebug or pcov) |

**On Windows, use forward slashes or doubled backslashes in shell commands;
binaries live in `vendor/bin/` (e.g. `vendor\bin\phpunit` in cmd).**

## Layout & conventions

```
src/                    # solutions (algorithms, code_katas, codility, data_structures, design_patterns)
  algorithms/           # math, strings, search, graph
  code_katas/           # e.g. bowling, tennis, mastermind
  codility/             # one directory per Codility lesson, .md/.pdf brief + .php solution
  data_structures/      # e.g. closure
  design_patterns/      # behavioral, creational, structural, concurrency, uml
tests/                  # mirrors src/ structure, tests\ psr-4 namespace
  phpunit.xml           # PHPUnit config lives HERE, not in the repo root
  bootstrap.php         # requires vendor/autoload.php
  utils/                # test helpers
docs/                   # kata write-ups (leap years, string calculator, games)
notes/                  # rough notes for katas
phpstan.neon            # PHPStan config (level 5, analyses src + tests)
phpstan-baseline.neon   # generated PHPStan baseline (do not hand-edit)
.editorconfig            # utf-8, LF, 4-space indent (2 for YAML), trim trailing whitespace
.github/workflows/ci.yml # CI: PHP 8.3 + 8.4, composer validate --strict, phpunit, phpstan
```

- Autoloading is **PSR-4 with explicit top-level prefixes**: each top-level
  directory under `src/` (`algorithms`, `code_katas`, `codility`,
  `data_structures`, `design_patterns`) is mapped in `composer.json`, so a class
  in `src/algorithms/math/Factorial.php` must be declared as
  `namespace algorithms\math;` (no top-level vendor prefix).
- Test files mirror the source path, e.g.
  `src/codility/arrays/OddOccurrencesInArray.php` →
  `tests/codility/arrays/OddOccurrencesInArrayTest.php` with
  `namespace tests\codility\arrays;` (autoloaded via composer `autoload-dev`).
- PHPUnit's `<source>` block includes `../src` (relative to `tests/phpunit.xml`);
  keep this so coverage only measures solution code.
- `.gitignore` excludes `vendor/`, `coverage/`, `.phpunit.cache`,
  `composer.lock`, `.idea`, `.phplint-cache` and PHPUnit result caches —
  do not commit them.

## Rules for agents

- Before adding a new solution, add its test first (TDD style) and keep both in
  the mirrored directory structure above.
- New classes: `final` where reasonable, strict, dependency-light code; no new
  external runtime dependencies.
- Do not modify vendor/, coverage/, or cache directories.
- Keep new code PHPStan-clean at level 5. Do not silence real errors with
  `@phpstan-ignore` comments, type casts or baseline entries; fix the cause.
- Keep Codility solutions next to their `.md`/`.pdf` brief in the same lesson
  folder.
- The test suite is expected to finish in well under a minute; do not add slow
  or networked tests.

## Known baseline (current)

- Test suite is green: 459 tests, 572 assertions, 0 failures (PHPUnit 12.5).
- PHPUnit reports warnings (10) and deprecation warnings (~978) originating
  from the historical source code (e.g. implicit nullable parameters). These
  are acknowledged noise; detail output is suppressed in `tests/phpunit.xml`.
  Do not treat them as regressions unless the *count of failing tests* changes.
- PHPStan level 5 is fully green (`composer stan` exits 0): the historical
  baseline in `phpstan-baseline.neon` is in sync, and the 24 non-baselineable
  errors (`method.tentativeReturnType`, `method.childParameterType`,
  `method.abstract`, `class.notFound`) previously reported in
  `src/design_patterns/` have been fixed at their source. Keep new code
  PHPStan-clean; regenerate the baseline only when intentionally changing it.