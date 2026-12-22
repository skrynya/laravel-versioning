# Laravel Versioning

[Українська](README.uk.md)

Framework-independent version validation and precedence comparison for PHP 8.3+. No Laravel runtime or database required.

[![Latest Version on Packagist](https://img.shields.io/packagist/v/skrynya/laravel-versioning.svg?style=flat-square)](https://packagist.org/packages/skrynya/laravel-versioning)
[![GitHub Tests Action Status](https://github.com/skrynya/laravel-versioning/actions/workflows/tests.yml/badge.svg)](https://github.com/skrynya/laravel-versioning/actions?query=workflow%3ATests+branch%3Amain)
[![Total Downloads](https://img.shields.io/packagist/dt/skrynya/laravel-versioning.svg?style=flat-square)](https://packagist.org/packages/skrynya/laravel-versioning)

## Install

```bash
composer require skrynya/laravel-versioning
```

## Built-in schemes

- `SemanticVersion`: strict SemVer 2.0.0 (`major.minor.patch`), optional prerelease and build metadata. No leading zeroes on numeric core or prerelease identifiers. Build metadata is ignored for precedence.
- `CalendarVersion`: the specific `YYYY.M.release` convention (`2026.12.1`, `2027.1.5`), years 1000–9999, months 1–12 without padding, positive release number up to 18 digits without padding. This is one calendar scheme, not every possible CalVer format.

```php
use Skrynya\Laravel\Versioning\Schemes\SemanticVersion;
use Skrynya\Laravel\Versioning\Schemes\CalendarVersion;

$semver = new SemanticVersion;
$semver->isValid('1.2.3-rc.1+build.42'); // true
$semver->compare('1.2.3-rc.1', '1.2.3'); // -1
$semver->compare('1.2.3+build.1', '1.2.3+build.2'); // 0

$calver = new CalendarVersion;
$calver->compare('2027.1.1', '2026.12.9'); // 1
$calver->isValid('2026.13.1'); // false
```

Both implementations expose `parse()` with named components as strings (and lists of string identifiers for semantic prerelease/build metadata). Numeric components compare without integer/float overflow; the package does not normalize or alter version strings. Invalid `parse()` or `compare()` inputs throw `Exceptions\InvalidVersionException`. Equality of precedence does not necessarily imply identical version strings.

## Custom schemes

Implement `Skrynya\Laravel\Versioning\Contracts\VersionScheme`:

```php
interface VersionScheme
{
    public function isValid(string $version): bool;
    public function compare(string $first, string $second): int;
}
```

Return negative, zero or positive for precedence. Reject invalid operands instead of silently normalizing them. Laravel consumers can resolve any implementation from the container or select it in their own configuration. No default binding is registered by this library.

## Development

```bash
composer install
composer test
```

GitHub Actions tests PHP 8.3–8.6.
