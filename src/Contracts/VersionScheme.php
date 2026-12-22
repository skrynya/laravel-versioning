<?php

declare(strict_types=1);

namespace Skrynya\Laravel\Versioning\Contracts;

interface VersionScheme
{
    public function isValid(string $version): bool;

    /**
     * Compare version precedence: negative, zero, or positive.
     * Invalid operands must raise an exception rather than be silently normalized.
     */
    public function compare(string $first, string $second): int;
}
