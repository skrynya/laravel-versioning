<?php

declare(strict_types=1);

namespace Skrynya\Laravel\Versioning\Schemes;

use Skrynya\Laravel\Versioning\Contracts\VersionScheme;
use Skrynya\Laravel\Versioning\Exceptions\InvalidVersionException;
use Skrynya\Laravel\Versioning\Support\NumericIdentifier;

final class SemanticVersion implements VersionScheme
{
    private const PATTERN = '/^(?<major>0|[1-9][0-9]*)\.(?<minor>0|[1-9][0-9]*)\.(?<patch>0|[1-9][0-9]*)(?:-(?<pre>[0-9A-Za-z-]+(?:\.[0-9A-Za-z-]+)*))?(?:\+(?<build>[0-9A-Za-z-]+(?:\.[0-9A-Za-z-]+)*))?$/D';

    public function isValid(string $version): bool
    {
        return $this->parts($version) !== null;
    }

    /** @return array{major: string, minor: string, patch: string, prerelease: list<string>, build: list<string>} */
    public function parse(string $version): array
    {
        return $this->parts($version) ?? throw new InvalidVersionException('Expected a valid Semantic Versioning 2.0 identifier.');
    }

    public function compare(string $first, string $second): int
    {
        $a = $this->parse($first);
        $b = $this->parse($second);

        foreach (['major', 'minor', 'patch'] as $part) {
            $result = NumericIdentifier::compare($a[$part], $b[$part]);
            if ($result !== 0) {
                return $result;
            }
        }

        $left = $a['prerelease'];
        $right = $b['prerelease'];
        if ($left === [] || $right === []) {
            return ($left === []) <=> ($right === []);
        }

        foreach ($left as $i => $identifier) {
            if (! isset($right[$i])) {
                return 1;
            }
            $other = $right[$i];
            if ($identifier === $other) {
                continue;
            }

            $leftNumeric = ctype_digit($identifier);
            $rightNumeric = ctype_digit($other);
            if ($leftNumeric !== $rightNumeric) {
                return $leftNumeric ? -1 : 1;
            }

            return $leftNumeric
                ? NumericIdentifier::compare($identifier, $other)
                : (strcmp($identifier, $other) <=> 0);
        }

        // Build metadata does not participate in SemVer precedence.
        return count($left) <=> count($right);
    }

    /** @return array{major: string, minor: string, patch: string, prerelease: list<string>, build: list<string>}|null */
    private function parts(string $version): ?array
    {
        if (preg_match(self::PATTERN, $version, $matches, PREG_UNMATCHED_AS_NULL) !== 1) {
            return null;
        }

        $prerelease = $matches['pre'] === null ? [] : explode('.', $matches['pre']);
        foreach ($prerelease as $identifier) {
            if (ctype_digit($identifier) && strlen($identifier) > 1 && $identifier[0] === '0') {
                return null;
            }
        }

        return [
            'major' => $matches['major'],
            'minor' => $matches['minor'],
            'patch' => $matches['patch'],
            'prerelease' => $prerelease,
            'build' => $matches['build'] === null ? [] : explode('.', $matches['build']),
        ];
    }
}
