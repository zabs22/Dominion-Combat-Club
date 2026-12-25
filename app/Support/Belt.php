<?php

namespace App\Support;

/**
 * Belt colours used by the rank picker and the coach cards.
 */
class Belt
{
    public const RANKS = [
        'white' => ['#f4f3ee', '#111318'],
        'blue' => ['#1746d1', '#111318'],
        'purple' => ['#6a25b8', '#111318'],
        'brown' => ['#6b3f22', '#111318'],
        'black' => ['#17181c', '#c8141e'],
    ];

    /** Inline CSS variables for a free-text rank such as "Brown belt, 2 stripes". */
    public static function style(?string $rank): string
    {
        foreach (self::RANKS as $name => [$cloth, $bar]) {
            if (str_contains(strtolower((string) $rank), $name)) {
                return "--c: {$cloth}; --b: {$bar}";
            }
        }

        [$cloth, $bar] = self::RANKS['black'];

        return "--c: {$cloth}; --b: {$bar}";
    }
}
