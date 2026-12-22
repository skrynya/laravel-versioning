# Laravel Versioning

[English](README.md)

Незалежна від фреймворку валідація та порівняння пріоритетності версій для PHP 8.3+. Laravel і база даних не потрібні.

## Встановлення

```bash
composer require skrynya/laravel-versioning
```

## Вбудовані схеми

- `SemanticVersion`: строгий SemVer 2.0.0 (`major.minor.patch`), опційні prerelease та build metadata. Без початкових нулів у числових компонентах версії та prerelease. Build metadata не впливають на пріоритетність.
- `CalendarVersion`: конкретний формат `YYYY.M.release` (`2026.12.1`, `2027.1.5`), роки 1000–9999, місяці 1–12 без початкового нуля, додатний номер релізу до 18 цифр без початкового нуля. Це одна календарна схема, а не всі можливі формати CalVer.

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

Обидві реалізації мають `parse()` з іменованими компонентами як рядками (та списками рядкових ідентифікаторів prerelease/build для SemVer). Числові компоненти порівнюються без переповнення integer/float; пакет не нормалізує й не змінює рядки версій. Некоректні дані для `parse()` або `compare()` спричиняють `Exceptions\InvalidVersionException`. Однакова пріоритетність не обов'язково означає однакові рядки версій.

## Власні схеми

Реалізуйте `Skrynya\Laravel\Versioning\Contracts\VersionScheme`:

```php
interface VersionScheme
{
    public function isValid(string $version): bool;
    public function compare(string $first, string $second): int;
}
```

Повертайте від'ємне число, нуль або додатне число відповідно до пріоритетності. Некоректні операнди мають відхилятися, а не мовчки нормалізуватися. Laravel-застосунки можуть отримувати реалізацію з контейнера або вибрати її у власній конфігурації. Бібліотека не реєструє стандартний binding.

## Розробка

```bash
composer install
composer test
```

GitHub Actions перевіряє PHP 8.3–8.6.
