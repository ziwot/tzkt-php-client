<?php

declare(strict_types=1);

namespace Tzkt;

/**
 * Rewrites query parameters generated from TzKT filter/select models into
 * TzKT's dotted filter syntax.
 *
 * Examples:
 *   id={"in":[12,14,52]}          -> id.in=12,14,52
 *   select={"fields":["id"]}      -> select.fields=id
 *   sort={"desc":"balance"}       -> sort.desc=balance
 */
final class QueryNormalizer
{
    public static function normalize(string $query): string
    {
        if ($query === '') {
            return '';
        }

        $pairs = [];

        foreach (explode('&', $query) as $part) {
            if ($part === '') {
                continue;
            }

            $parts = explode('=', $part, 2);
            $key = self::decode($parts[0]);
            self::appendPair($pairs, $key, array_key_exists(1, $parts) ? self::decode($parts[1]) : null);
        }

        $encoded = [];
        foreach ($pairs as [$key, $value]) {
            $encoded[] = $value === null
                ? rawurlencode($key)
                : rawurlencode($key) . '=' . rawurlencode($value);
        }

        return implode('&', $encoded);
    }

    /**
     * @param list<array{0: string, 1: string|null}> $pairs
     */
    private static function appendPair(array &$pairs, string $key, ?string $value): void
    {
        if ($value === null) {
            $pairs[] = [$key, null];

            return;
        }

        $decoded = json_decode($value, true);

        // Scalar strings (including valid JSON scalars such as "123" or "true")
        // are left untouched. Only JSON objects/arrays are rewritten.
        if (!is_array($decoded)) {
            $pairs[] = [$key, $value];

            return;
        }

        if ($decoded === []) {
            return;
        }

        self::flatten($decoded, $key, $pairs);
    }

    /**
     * @param array<mixed>                              $data
     * @param list<array{0: string, 1: string|null}>    $pairs
     */
    private static function flatten(array $data, string $prefix, array &$pairs): void
    {
        foreach ($data as $key => $value) {
            $name = $prefix . '.' . $key;

            if (is_array($value)) {
                if ($value === []) {
                    continue;
                }

                if (array_is_list($value)) {
                    $items = [];
                    foreach ($value as $item) {
                        if ($item !== null) {
                            $items[] = self::stringify($item);
                        }
                    }

                    if ($items !== []) {
                        $pairs[] = [$name, implode(',', $items)];
                    }

                    continue;
                }

                self::flatten($value, $name, $pairs);
                continue;
            }

            if ($value === null) {
                continue;
            }

            $pairs[] = [$name, self::stringify($value)];
        }
    }

    private static function stringify(mixed $value): string
    {
        if (is_bool($value)) {
            return $value ? 'true' : 'false';
        }

        if (is_string($value) || is_int($value) || is_float($value)) {
            return (string) $value;
        }

        return json_encode($value, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?: '';
    }

    private static function decode(string $value): string
    {
        return rawurldecode(str_replace('+', ' ', $value));
    }
}
