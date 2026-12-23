<?php

namespace App\Services;

/**
 * Turns the address of a Vimeo or YouTube video into the address of its player.
 */
class VideoLink
{
    /**
     * @return array{site: string, player: string}|null
     */
    public static function parse(string $url): ?array
    {
        if (preg_match('~^https://(?:www\.)?vimeo\.com/(\d+)(?:/([0-9a-f]+))?(?:[?#].*)?$~', $url, $match) || preg_match('~^https://player\.vimeo\.com/video/(\d+)~', $url, $match)) {
            return ['site' => 'Vimeo', 'player' => "https://player.vimeo.com/video/{$match[1]}".(isset($match[2]) ? "?h={$match[2]}" : '')];
        }

        if (preg_match('~^https://(?:(?:www\.|m\.)?youtube\.com/(?:watch\?(?:[^#\s]*&)?v=|embed/|shorts/|live/)|youtu\.be/)([\w-]{11})(?![\w-])~', $url, $match)) {
            return ['site' => 'YouTube', 'player' => "https://www.youtube-nocookie.com/embed/{$match[1]}"];
        }

        return null;
    }
}
