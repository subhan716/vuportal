<?php

namespace App\Services;

use Illuminate\Support\Str;

/**
 * Lists typed in the admin panel with one item per line.
 */
class TextLines
{
    /**
     * @return list<string>
     */
    public static function items(?string $text): array
    {
        return array_values(array_filter(array_map(trim(...), preg_split('/\R/u', (string) $text)), fn (string $line): bool => $line !== ''));
    }

    /**
     * Lines written as "name | detail".
     *
     * @return array<string, string>
     */
    public static function pairs(?string $text): array
    {
        return collect(self::items($text))
            ->mapWithKeys(fn (string $line): array => str_contains($line, '|')
                ? [trim(Str::beforeLast($line, '|')) => trim(Str::afterLast($line, '|'))]
                : [$line => ''])
            ->all();
    }
}
