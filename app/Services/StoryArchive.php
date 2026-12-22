<?php

namespace App\Services;

class StoryArchive
{
    /**
     * Full success-story articles, keyed by slug.
     *
     * @return array<string, array{title: string, paragraphs: list<string>, image: string, name: string, subtitle: ?string, photo: string, focus: string}>
     */
    public static function all(): array
    {
        $path = storage_path('app/success_stories.json');

        if (! is_file($path)) {
            return [];
        }

        $stories = json_decode(ltrim(file_get_contents($path), "\xEF\xBB\xBF"), true) ?? [];

        $profiles = config('portal.story_profiles');

        return collect($stories)->map(function (array $story, string $slug) use ($profiles): array {
            $paragraphs = array_map(TextRepair::encoding(...), $story['paragraphs'] ?? []);

            $story['paragraphs'] = self::joinWrappedLines(array_values(array_filter(
                $paragraphs,
                fn (string $paragraph): bool => preg_match('/\p{L}/u', $paragraph) === 1,
            )));

            return [...$story, ...$profiles[$slug] ?? [
                'name' => $story['title'],
                'subtitle' => null,
                'photo' => $story['image'],
                'focus' => '50%',
            ]];
        })->all();
    }

    /**
     * Some articles were stored one screen line at a time. Rebuild their paragraphs, which end
     * where a short line closes a sentence.
     *
     * @param  list<string>  $lines
     * @return list<string>
     */
    private static function joinWrappedLines(array $lines): array
    {
        if (count($lines) < 4 || max(array_map(mb_strlen(...), $lines)) > 100) {
            return $lines;
        }

        $paragraphs = [''];

        foreach ($lines as $line) {
            $paragraphs[] = trim(array_pop($paragraphs).' '.$line);

            if (mb_strlen($line) < 45 && preg_match('/[.”"]$/u', $line) === 1) {
                $paragraphs[] = '';
            }
        }

        return array_values(array_filter($paragraphs));
    }
}
