# Geolara

Geography utilities for Laravel: service provider and facades wiring Guzzle-backed HTTP clients to Geonames (countries), Telize/Ipapi (IP geolocation), and Restcountries (phone codes).

This package targets Laravel 10 and PHP 8.1+.

## Requirements

- PHP >= 8.1
- Laravel 10 (illuminate/support ^10)

## Installation

Install via Composer:

```
composer require maxyc/geolara
```

Then register and publish the config if needed (Service Provider is auto-discoverable if you enable it via your app; otherwise register it manually):

```
php artisan vendor:publish --provider="Maxyc\\Laravel\\Geography\\ServiceProvider"
```

## Configuration

The publishable config file exposes provider choices and credentials (e.g. Geonames username).

## Development

This repository includes baseline QA tooling and CI for contributors.

- Install dependencies:
  - `composer install`
- Run tests (Orchestra Testbench + PHPUnit):
  - `composer test`
- Static analysis (PHPStan/Larastan level 7):
  - `composer analyse`
- Code style check (PSR-12 via PHP-CS-Fixer, dry run):
  - `composer cs`
- Security audit (Composer Audit):
  - `composer audit`

You can also run PHP-CS-Fixer locally to auto-fix style issues:

```
vendor/bin/php-cs-fixer fix
```

PHPUnit is configured via `phpunit.xml.dist` and boots Orchestra Testbench through `tests/bootstrap.php` to provide a minimal Laravel application context for package tests.

## Continuous Integration

GitHub Actions workflow runs on PHP 8.1 and 8.2 and executes:

- Composer validation
- PHP-CS-Fixer (dry run)
- PHPStan/Larastan
- PHPUnit with code coverage
- Composer audit

See `.github/workflows/ci.yml`.

## Contributing

See [CONTRIBUTING.md](CONTRIBUTING.md) for guidelines on setting up the environment and running the QA suite locally.
