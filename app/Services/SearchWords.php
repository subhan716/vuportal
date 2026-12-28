<?php

namespace App\Services;

use Illuminate\Support\Str;

/**
 * Turns text into plain words, and tells how alike two words are.
 */
class SearchWords
{
    private const array IGNORED = ['a', 'an', 'and', 'are', 'at', 'can', 'do', 'for', 'from', 'how', 'i', 'in', 'is', 'me', 'my', 'of', 'on', 'or', 'the', 'to', 'what', 'when', 'where', 'which', 'who', 'with'];

    /**
     * Lower-case words without accents, so "B.Ed." and "BEd" are the same word, and so are "12th" and "12".
     *
     * @return list<string>
     */
    public static function of(string $text): array
    {
        $text = Str::lower(Str::ascii(TextRepair::encoding($text)));
        $text = preg_replace(["/(?<=\\b[a-z])\\.(?=[a-z])|'/", '/\b(\d+)(st|nd|rd|th)\b/'], ['', '$1'], $text);

        return array_values(array_diff(preg_split('/[^a-z0-9]+/', $text, -1, PREG_SPLIT_NO_EMPTY), self::IGNORED));
    }

    /**
     * How well a typed word fits another one that is spelled right: 1 when equal, 0 when unrelated.
     */
    public static function match(string $typed, string $word): float
    {
        return match (true) {
            $typed === $word => 1.0,
            str_starts_with($word, $typed) => 0.95 - min(0.15, (strlen($word) - strlen($typed)) * 0.015),
            strlen($typed) > 2 && self::stem($typed) === self::stem($word) => 0.9,
            default => 0.0,
        };
    }

    /**
     * How well a misspelled word fits another one. Short words and numbers have to be exact, so MBA never finds BBA.
     *
     * @param  bool  $strict  Only allow one wrong letter in a long word
     */
    public static function similarity(string $typed, string $word, bool $strict = false): float
    {
        $length = strlen($typed);

        if ($length < 4 || strlen($word) < 4 || preg_match('/\d/', $typed.$word)) {
            return 0.0;
        }

        $allowed = match (true) {
            $strict => $length >= 6 ? 1 : 0,
            $length < 6 => 1,
            $length < 10 => 2,
            default => 3,
        };

        if ($allowed === 0) {
            return 0.0;
        }

        if (abs(strlen($word) - $length) <= $allowed) {
            $distance = self::distance($typed, $word);

            if ($distance <= $allowed) {
                return 0.8 - $distance * 0.08 - ($typed[0] === $word[0] ? 0 : 0.05);
            }
        }

        if ($strict || $length < 5) {
            return 0.0;
        }

        if (strlen($word) > $length && self::distance($typed, substr($word, 0, $length)) === 1) {
            return 0.62;
        }

        return metaphone($typed) === metaphone($word) && levenshtein($typed, $word) <= $length / 2 ? 0.55 : 0.0;
    }

    /**
     * A word without its ending, so "designing" finds "design" and "fees" finds "fee".
     */
    private static function stem(string $word): string
    {
        $stem = preg_replace(['/ies$/', '/(?<=[a-z]{4})ings?$/', '/(?<=[a-z]{2}[^s])s$/'], ['y', '', ''], $word);

        return strlen($stem) >= 3 ? $stem : $word;
    }

    /**
     * Number of wrong letters, where two swapped neighbours count as one.
     */
    private static function distance(string $a, string $b): int
    {
        $distance = levenshtein($a, $b);

        if ($distance === 2 && strlen($a) === strlen($b)) {
            $start = strspn($a ^ $b, "\0");

            if ($a[$start] === $b[$start + 1] && $a[$start + 1] === $b[$start]) {
                return 1;
            }
        }

        return $distance;
    }
}
