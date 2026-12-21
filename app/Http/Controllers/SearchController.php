<?php

namespace App\Http\Controllers;

use App\Models\Achiever;
use App\Models\Course;
use App\Models\Event;
use App\Models\ImportantDate;
use App\Models\SuccessStory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('query', ''));
        $events = collect();
        $stories = collect();
        $courses = collect();
        $achievers = collect();

        if ($q !== '') {
            $json = Cache::remember('search_v3_' . md5(mb_strtolower($q)), 300, function () use ($q) {
                return json_encode([
                    'events' => Event::active()
                        ->select('id', 'title', 'subtitle', 'slug')
                        ->where(fn ($query) => $query->where('title', 'like', "%{$q}%")->orWhere('subtitle', 'like', "%{$q}%"))
                        ->limit(15)
                        ->get()->map(fn ($i) => $i->only(['title', 'subtitle', 'slug']))->all(),
                    'stories' => SuccessStory::active()
                        ->select('id', 'name', 'target_url')
                        ->where('name', 'like', "%{$q}%")
                        ->limit(15)
                        ->get()->map(fn ($i) => $i->only(['name', 'target_url']))->all(),
                    'courses' => Course::active()
                        ->select('id', 'title', 'slug')
                        ->where(fn ($query) => $query->where('title', 'like', "%{$q}%")->orWhere('overview', 'like', "%{$q}%"))
                        ->limit(15)
                        ->get()->map(fn ($i) => $i->only(['title', 'slug']))->all(),
                    'achievers' => Achiever::active()
                        ->select('id', 'name', 'type', 'degree')
                        ->where(fn ($query) => $query->where('name', 'like', "%{$q}%")->orWhere('degree', 'like', "%{$q}%"))
                        ->limit(15)
                        ->get()->map(fn ($i) => $i->only(['name', 'type', 'degree']))->all(),
                ]);
            });

            $results = json_decode($json);
            $events = collect($results->events ?? []);
            $stories = collect($results->stories ?? []);
            $courses = collect($results->courses ?? []);
            $achievers = collect($results->achievers ?? []);
        }

        $datesJson = Cache::remember('important_dates_v3', 600, fn () => json_encode(
            ImportantDate::active()->get()->map(fn ($i) => $i->only(['date_label', 'title', 'url']))->all()
        ));
        $importantDates = collect(json_decode($datesJson));

        return view('pages.search', [
            'query' => $q,
            'events' => $events,
            'stories' => $stories,
            'courses' => $courses,
            'achievers' => $achievers,
            'importantDates' => $importantDates,
        ]);
    }
}
