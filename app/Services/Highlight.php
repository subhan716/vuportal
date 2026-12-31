<?php

namespace App\Services;

use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\HtmlString;

/**
 * Makes the first mention of the university or the institute bold in a text.
 */
class Highlight
{
    private const string UNIVERSITY = '/Virtual University(?: of Pakistan)?/';

    private const string INSTITUTE = '/Computer Connection Institute/i';

    /**
     * The text, safe to print, with the first mention in bold.
     */
    public static function first(string|Htmlable $text): HtmlString
    {
        return new HtmlString(preg_replace(self::UNIVERSITY, '<strong class="font-bold">$0</strong>', e($text), 1));
    }

    /**
     * The text, safe to print, with the first mentions of the institute and of the university in bold.
     */
    public static function institute(string|Htmlable $text): HtmlString
    {
        return new HtmlString(preg_replace(self::INSTITUTE, '<strong class="font-bold">$0</strong>', self::first($text)->toHtml(), 1));
    }

    /**
     * Paragraphs of one text, where only the first mention in all of them is bold.
     *
     * @param  iterable<string>  $paragraphs
     * @return list<HtmlString>
     */
    public static function paragraphs(iterable $paragraphs): array
    {
        $isFound = false;
        $printed = [];

        foreach ($paragraphs as $paragraph) {
            $printed[] = $isFound ? new HtmlString(e($paragraph)) : self::first($paragraph);
            $isFound = $isFound || preg_match(self::UNIVERSITY, (string) $paragraph) === 1;
        }

        return $printed;
    }
}
