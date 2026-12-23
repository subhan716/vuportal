<?php

namespace App\Http\Controllers;

use App\Models\Achiever;
use App\Models\Course;
use App\Models\Event;
use App\Models\ImportantDate;
use App\Models\SiteSetting;
use App\Models\Slider;
use App\Models\SuccessStory;
use App\Services\AboutContent;
use App\Services\StoryArchive;
use App\Services\TextRepair;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;

class HomeController extends Controller
{
    public function index(AboutContent $about): View
    {
        $medalists = Achiever::active()->where('type', 'gold_medalist');

        return view('pages.home', [
            'about' => $about,
            'slides' => Slider::active()->get(),
            'notice' => ImportantDate::nextUpcoming(),
            'dates' => ImportantDate::active()->get()->filter(fn (ImportantDate $date): bool => $date->calendarDate() !== null),
            'faculties' => config('portal.faculties'),
            'courses' => Course::active()->get(['title', 'slug', 'duration']),
            'stats' => [
                'campuses' => max(0, (int) SiteSetting::getValue('stat_campuses', '2')),
                'systems' => max(0, (int) SiteSetting::getValue('stat_systems', '360')),
                'events' => Event::where('is_active', true)->count(),
                'medalists' => (clone $medalists)->count(),
            ],
            'medalists' => $medalists->take(8)->get(),
            'positionHolders' => Achiever::active()->where('type', 'position_holder')->get(),
            'stories' => $this->featuredStories(),
            'graduates' => SuccessStory::active()->get()->reject(
                fn (SuccessStory $story): bool => array_key_exists(basename($story->target_url), config('portal.featured_stories')),
            ),
            'events' => Event::active()->with(['photos' => fn ($query) => $query->limit(1)])->take(16)->get(),
        ]);
    }

    /**
     * Featured graduates that have both a database record and a published article.
     *
     * @return Collection<int, array{name: string, image: string, focus: string, excerpt: string, url: string}>
     */
    private function featuredStories(): Collection
    {
        $articles = StoryArchive::all();
        $records = SuccessStory::active()->get()->keyBy(fn (SuccessStory $story): string => basename($story->target_url));

        return collect(config('portal.featured_stories'))
            ->filter(fn (array $photo, string $slug): bool => isset($articles[$slug], $records[$slug]))
            ->map(fn (array $photo, string $slug): array => [
                'name' => $records[$slug]->name,
                'image' => $photo['image'] ?? $records[$slug]->image_path,
                'focus' => $photo['focus'],
                'excerpt' => TextRepair::excerpt($articles[$slug]['paragraphs'][0] ?? '', 240),
                'url' => route('success-stories.show', $slug),
            ])
            ->values();
    }
}
