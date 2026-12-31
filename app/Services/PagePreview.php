<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Event;
use App\Models\SuccessStory;
use App\Models\User;
use Illuminate\Support\Facades\Cache;

/**
 * Lets an admin see a public page with text that is not saved yet. The text is kept for a short time, and only
 * the admin who typed it sees it, on addresses with the preview parameter.
 */
class PagePreview
{
    public const string PARAMETER = 'page_preview';

    private const int MINUTES = 60;

    /**
     * @param  array<string, string>  $values
     */
    public static function keep(User $user, string $page, string $section, array $values): void
    {
        Cache::put(self::cacheKey($user, "{$page}.{$section}"), $values, now()->addMinutes(self::MINUTES));
    }

    /**
     * Unsaved values to show in place of the saved ones, by field.
     *
     * @return array<string, string>
     */
    public static function values(string $page): array
    {
        $preview = self::current();

        return $preview !== null && str_starts_with($preview, "{$page}.") && AdminMenu::isOpenTo($page, auth()->user())
            ? Cache::get(self::cacheKey(auth()->user(), $preview), [])
            : [];
    }

    public static function isOn(): bool
    {
        return self::current() !== null;
    }

    /**
     * Addresses that show a section: the main one under an empty key, and others for the fields whose names start with a key.
     *
     * @return array<string, string>
     */
    public static function urls(string $page, string $section): array
    {
        $course = fn (): ?string => ($slug = Course::active()->value('slug')) ? route('programs.show', $slug) : null;
        $event = fn (): ?string => ($slug = Event::active()->value('slug')) ? route('campus.event', $slug) : null;
        $story = fn (): ?string => SuccessStory::active()->get()->first(fn (SuccessStory $story): bool => $story->hasArticle())?->link();

        $urls = [
            '' => route(...(array) (config("pages.{$page}.sections.{$section}.route") ?? config("pages.{$page}.route"))),
            ...match ("{$page}.{$section}") {
                'other.details' => ['course_' => $course(), 'story_' => $story()],
                'other.events' => ['event_' => $event()],
                'other.search' => [
                    'search_results' => route('search', ['query' => 'computer']),
                    'search_corrected' => route('search', ['query' => 'compter']),
                    'search_empty' => route('search', ['query' => 'zzzzzz']),
                ],
                default => [],
            },
        ];

        return array_map(
            fn (string $url): string => $url.(str_contains($url, '?') ? '&' : '?').self::PARAMETER."={$page}.{$section}",
            array_filter($urls),
        );
    }

    private static function current(): ?string
    {
        $preview = request()->query(self::PARAMETER);

        return is_string($preview) && auth()->user()?->is_active && auth()->user()->hasRole('content_manager') ? $preview : null;
    }

    private static function cacheKey(User $user, string $section): string
    {
        return "page-preview.{$user->id}.{$section}";
    }
}
