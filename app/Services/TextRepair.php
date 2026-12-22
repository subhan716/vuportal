<?php

namespace App\Services;

class TextRepair
{
    /**
     * Restore UTF-8 punctuation that was imported as Latin-1 (e.g. "â€™" for an apostrophe).
     */
    public static function encoding(string $text): string
    {
        return preg_replace_callback(
            '/\x{00E2}[\x{0080}-\x{00BF}]{2}|\x{00C2}[\x{0080}-\x{00BF}]/u',
            fn (array $match): string => mb_convert_encoding($match[0], 'ISO-8859-1', 'UTF-8'),
            $text,
        ) ?? $text;
    }

    /**
     * Shorten text to whole sentences where possible, otherwise to whole words.
     */
    public static function excerpt(string $text, int $length): string
    {
        if (mb_strlen($text) <= $length) {
            return $text;
        }

        $start = mb_substr($text, 0, $length + 1);

        return preg_match('/^.{60,}[.!?](?=\s+\p{Lu})/su', $start, $match) === 1
            ? $match[0]
            : str($text)->limit($length, preserveWords: true)->toString();
    }
}
