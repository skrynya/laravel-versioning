<?php

declare(strict_types=1);

namespace Skrynya\Laravel\Versioning\Support;

/** @internal Compare canonical decimal digit strings without integer or float overflow. */
final class NumericIdentifier
{
    public static function compare(string $first, string $second): int
    {
        return (strlen($first) <=> strlen($second)) ?: (strcmp($first, $second) <=> 0);
    }
}
