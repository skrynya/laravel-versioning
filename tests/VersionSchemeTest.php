<?php

declare(strict_types=1);

use Skrynya\Laravel\Versioning\Contracts\VersionScheme;
use Skrynya\Laravel\Versioning\Exceptions\InvalidVersionException;
use Skrynya\Laravel\Versioning\Schemes\CalendarVersion;
use Skrynya\Laravel\Versioning\Schemes\SemanticVersion;

it('supports both implementations through the common contract', function (): void {
    expect(new SemanticVersion)->toBeInstanceOf(VersionScheme::class)
        ->and(new CalendarVersion)->toBeInstanceOf(VersionScheme::class);
});

it('strictly validates standard semantic versions and prerelease identifiers', function (): void {
    $scheme = new SemanticVersion;
    foreach (['0.0.0', '1.2.3', '1.0.0-alpha.1', '1.2.3-0.3.7', '1.2.3+001', '1.2.3-x-y-z.--+21AF', '1.2.3-01a'] as $valid) {
        expect($scheme->isValid($valid))->toBeTrue();
    }
    foreach (['v1.2.3', '1.2', '01.2.3', '1.02.3', '1.2.03', '1.2.3-01', '1.2.3-rc.00', '1.2.3-', '1.2.3+', '1.2.3-rc..1', '1.2.3+a..b', '1.2.3-ä', "1.2.3\n", '1.2.3 '] as $invalid) {
        expect($scheme->isValid($invalid))->toBeFalse()
            ->and(fn () => $scheme->compare($invalid, '1.2.3'))->toThrow(InvalidVersionException::class);
    }
    expect($scheme->parse('12.3.0-rc.1+001'))->toBe([
        'major' => '12', 'minor' => '3', 'patch' => '0', 'prerelease' => ['rc', '1'], 'build' => ['001'],
    ]);
});

it('compares semantic precedence according to SemVer including numeric and lexical prerelease ordering', function (): void {
    $scheme = new SemanticVersion;
    $ordered = ['1.0.0-alpha', '1.0.0-alpha.1', '1.0.0-alpha.beta', '1.0.0-beta', '1.0.0-beta.2', '1.0.0-beta.11', '1.0.0-rc.1', '1.0.0', '1.0.1', '1.1.0', '2.0.0'];
    foreach ($ordered as $i => $older) {
        foreach (array_slice($ordered, $i + 1) as $newer) {
            expect($scheme->compare($older, $newer))->toBe(-1)
                ->and($scheme->compare($newer, $older))->toBe(1);
        }
    }
    expect($scheme->compare('1.2.3+build.1', '1.2.3+build.2'))->toBe(0)
        ->and($scheme->compare('1.2.3-9', '1.2.3-alpha'))->toBe(-1)
        ->and($scheme->compare('1.2.3-A', '1.2.3-a'))->toBe(-1)
        ->and($scheme->compare('1.2.3-9007199254740993', '1.2.3-9007199254740994'))->toBe(-1)
        ->and($scheme->compare('99999999999999999999.0.0', '100000000000000000000.0.0'))->toBe(-1);
});

it('preserves the existing strict year.month.release convention', function (): void {
    $scheme = new CalendarVersion;
    expect($scheme->parse('2026.12.1'))->toBe(['year' => '2026', 'month' => '12', 'release' => '1'])
        ->and($scheme->compare('2027.1.1', '2026.12.99'))->toBe(1)
        ->and($scheme->compare('2026.12.10', '2026.12.9'))->toBe(1)
        ->and($scheme->compare('2026.12.999999999999999998', '2026.12.999999999999999999'))->toBe(-1);
    foreach (['1.2.3', '2026.01.1', '2026.13.1', '2026.12.0', '2026.12.01', "2026.12.1\n", '2026.12.99999999999999999999', '2026.12.1-rc'] as $invalid) {
        expect($scheme->isValid($invalid))->toBeFalse()
            ->and(fn () => $scheme->compare('2026.12.1', $invalid))->toThrow(InvalidVersionException::class);
    }
});
