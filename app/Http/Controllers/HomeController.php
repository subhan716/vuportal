<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\SiteSetting;
use App\Models\Slider;
use App\Models\SuccessStory;
use App\Services\PortalCache;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    public function index()
    {
        $slidersJson = Cache::remember('home_sliders_v1', 600, fn () => json_encode(
            Slider::active()->get()->map(fn ($s) => $s->only(['title', 'alt_text', 'image_path', 'tooltip_path']))->all()
        ));

        $storiesJson = Cache::remember('home_stories_v1', 600, fn () => json_encode(
            SuccessStory::active()->take(6)->get()->map(fn ($s) => $s->only(['name', 'image_path', 'target_url']))->all()
        ));

        $eventsJson = Cache::remember('home_events_v1', 600, fn () => json_encode(
            Event::active()->take(6)->get()->map(fn ($e) => $e->only(['title', 'subtitle', 'slug', 'thumbnail_path']))->all()
        ));

        $stats = Cache::remember('home_stats_v1', 600, fn () => [
            'campuses' => max(0, (int) SiteSetting::getValue('stat_campuses', '2')),
            'systems' => max(0, (int) SiteSetting::getValue('stat_systems', '360')),
            'events' => max(0, (int) SiteSetting::getValue('stat_events', '50')),
            'hec' => min(100, max(0, (int) SiteSetting::getValue('stat_hec', '100'))),
        ]);

        return view('pages.home', [
            'sliders' => collect(json_decode($slidersJson)),
            'importantDates' => PortalCache::importantDates(),
            'successStories' => collect(json_decode($storiesJson)),
            'events' => collect(json_decode($eventsJson)),
            'stats' => $stats,
        ]);
    }
}
