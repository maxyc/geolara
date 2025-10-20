# Contributing

Thanks for your interest in contributing to Geolara!

## Development environment

- PHP 8.1 or 8.2
- Composer v2

Install dependencies:

```
composer install
```

## QA commands

- Code style (PSR-12, dry run):
  - `composer cs`
- Static analysis (PHPStan/Larastan level 7):
  - `composer analyse`
- Tests (PHPUnit via Orchestra Testbench):
  - `composer test`
- Security audit:
  - `composer audit`

To auto-fix code style locally:

```
vendor/bin/php-cs-fixer fix
```

## Running tests

PHPUnit is configured via `phpunit.xml.dist` and boots Orchestra Testbench using `tests/bootstrap.php`.
Create your test cases under `tests/` and, if needed, extend `Orchestra\Testbench\TestCase`.

## Pull Requests

1. Create a feature branch from the latest `main`.
2. Ensure QA passes locally (`composer cs`, `composer analyse`, `composer test`).
3. Submit a clear PR description explaining the change.
