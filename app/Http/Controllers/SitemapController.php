<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Event;
use App\Models\SuccessStory;
use App\Services\PortalLayout;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;

class SitemapController extends Controller
{
    /**
     * Every public page, for search engines. Hidden entries are left out.
     */
    public function index(PortalLayout $layout): Response
    {
        $pages = [
            route('home', [], false),
            route('admissions', [], false),
            route('contact', [], false),
            ...array_map(fn (array $campus): string => route('campus.tour', $campus['slug'], false), $layout->contact()['campuses']),
            ...array_map(fn (string $page): string => route("campus.{$page}", [], false), ['facilities', 'faculty', 'gallery', 'gold-medalists', 'position-holders']),
            ...array_map(fn (string $section): string => route('about.page', $section, false), ['welcome', 'ceo-message', 'affiliations', 'harassment-policy']),
        ];

        $entries = collect($pages)->map(fn (string $path): array => ['path' => $path, 'updated' => null])
            ->concat($this->entries(Course::active()->get(['slug', 'updated_at']), 'programs.show'))
            ->concat($this->entries(SuccessStory::active()->withArticle()->get(['slug', 'updated_at']), 'success-stories.show'))
            ->concat($this->entries(Event::active()->get(['slug', 'updated_at']), 'campus.event'))
            ->map(fn (array $entry): array => ['url' => $layout->publicUrl($entry['path']), 'updated' => $entry['updated']]);

        return response()->view('sitemap', ['entries' => $entries])->header('Content-Type', 'application/xml');
    }

    /**
     * Lets search engines read the whole site and points them to the sitemap.
     */
    public function robots(PortalLayout $layout): Response
    {
        return response("User-agent: *\nDisallow:\n\nSitemap: {$layout->publicUrl('/sitemap.xml')}\n")->header('Content-Type', 'text/plain');
    }

    /**
     * @param  Collection<int, Course|Event|SuccessStory>  $records
     * @return Collection<int, array{path: string, updated: ?string}>
     */
    private function entries(Collection $records, string $route): Collection
    {
        return $records->toBase()->map(fn (Course|Event|SuccessStory $record): array => [
            'path' => route($route, $record->slug, false),
            'updated' => $record->updated_at?->toDateString(),
        ]);
    }
}
