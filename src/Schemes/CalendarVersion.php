<?php

declare(strict_types=1);

namespace Skrynya\Laravel\Versioning\Schemes;

use Skrynya\Laravel\Versioning\Contracts\VersionScheme;
use Skrynya\Laravel\Versioning\Exceptions\InvalidVersionException;
use Skrynya\Laravel\Versioning\Support\NumericIdentifier;

final class CalendarVersion implements VersionScheme
{
    private const PATTERN = '/^(?<year>[1-9][0-9]{3})\.(?<month>[1-9]|1[0-2])\.(?<release>[1-9][0-9]{0,17})$/D';

    public function isValid(string $version): bool
    {
        return preg_match(self::PATTERN, $version) === 1;
    }

    /** @return array{year: string, month: string, release: string} */
    public function parse(string $version): array
    {
        if (preg_match(self::PATTERN, $version, $matches) !== 1) {
            throw new InvalidVersionException('Expected calendar version YYYY.M.release, e.g. 2026.12.1.');
        }

        return ['year' => $matches['year'], 'month' => $matches['month'], 'release' => $matches['release']];
    }

    public function compare(string $first, string $second): int
    {
        $a = $this->parse($first);
        $b = $this->parse($second);

        foreach ($a as $key => $value) {
            $result = NumericIdentifier::compare($value, $b[$key]);
            if ($result !== 0) {
                return $result;
            }
        }

        return 0;
    }
}
