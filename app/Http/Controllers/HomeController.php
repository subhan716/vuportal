<?php

namespace App\Http\Controllers;

use App\Models\Achiever;
use App\Models\Course;
use App\Models\DegreeFaculty;
use App\Models\DegreeLevel;
use App\Models\Event;
use App\Models\ImportantDate;
use App\Models\Slider;
use App\Models\SuccessStory;
use App\Services\AboutContent;
use App\Services\PageContent;
use App\Services\PortalLayout;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(AboutContent $about, PortalLayout $layout): View
    {
        $medalists = Achiever::active()->where('type', 'gold_medalist');
        [$stories, $graduates] = SuccessStory::active()->get()->partition(fn (SuccessStory $story): bool => $story->is_featured && $story->hasArticle());

        return view('pages.home', [
            'about' => $about,
            'content' => new PageContent('home'),
            'slides' => Slider::active()->get(),
            'notice' => ImportantDate::nextUpcoming(),
            'dates' => ImportantDate::active()->get()->filter(fn (ImportantDate $date): bool => $date->calendarDate() !== null),
            'faculties' => DegreeFaculty::active()->get(),
            'degreeLevels' => DegreeLevel::active()->get(),
            'admissions' => new PageContent('admissions'),
            'courses' => Course::active()->get(['title', 'slug', 'duration']),
            'stats' => [
                'campuses' => max(0, (int) $layout->settings()->text('campus_count')),
                'systems' => max(0, (int) $layout->settings()->text('computer_count')),
                'events' => Event::where('is_active', true)->count(),
                'medalists' => (clone $medalists)->count(),
            ],
            'medalists' => $medalists->take(8)->get(),
            'positionHolders' => Achiever::active()->where('type', 'position_holder')->get(),
            'stories' => $stories,
            'graduates' => $graduates,
            'events' => Event::active()->with(['photos' => fn ($query) => $query->limit(1)])->take(16)->get(),
        ]);
    }
}
