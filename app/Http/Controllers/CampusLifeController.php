<?php

namespace App\Http\Controllers;

use App\Models\Achiever;
use App\Models\Event;
use App\Models\FacultyMember;
use App\Models\ImportantDate;
use App\Services\PageContent;
use App\Services\PortalLayout;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;

class CampusLifeController extends Controller
{
    public function tour(string $campus, PortalLayout $layout)
    {
        $contact = $layout->contact();
        [$current, $others] = collect($contact['campuses'])->partition(fn (array $item): bool => $item['slug'] === $campus);

        abort_if($current->isEmpty(), 404);

        return view('pages.campus_life.tour', [
            'campus' => $current->first(),
            'otherCampuses' => $others,
            'contact' => $contact,
            'importantDates' => ImportantDate::active()->get(),
        ]);
    }

    public function faculty()
    {
        return view('pages.campus_life.faculty', [
            'members' => FacultyMember::active()->get(),
            'importantDates' => ImportantDate::active()->get(),
        ]);
    }

    public function facilities()
    {
        return view('pages.campus_life.facilities', [
            'content' => new PageContent('facilities'),
            'importantDates' => ImportantDate::active()->get(),
        ]);
    }

    public function goldMedalists()
    {
        return view('pages.campus_life.gold_medalists', [
            'achievers' => Achiever::active()->where('type', 'gold_medalist')->paginate(24),
            'importantDates' => ImportantDate::active()->get(),
        ]);
    }

    public function positionHolders()
    {
        return view('pages.campus_life.position_holders', [
            'achievers' => Achiever::active()->where('type', 'position_holder')->paginate(24),
            'importantDates' => ImportantDate::active()->get(),
        ]);
    }

    public function gallery()
    {
        return view('pages.campus_life.gallery', [
            'events' => Event::active()->withCount('photos')->with(['photos' => fn ($query) => $query->limit(1)])->paginate(11),
            'importantDates' => ImportantDate::active()->get(),
        ]);
    }

    public function event(string $slug)
    {
        $event = Event::with('photos')->where('slug', $slug)->where('is_active', true)->firstOrFail();

        return view('pages.campus_life.event', [
            'event' => $event,
            'moreEvents' => $this->eventsAfter($event),
            'importantDates' => ImportantDate::active()->get(),
        ]);
    }

    /**
     * Send an event's address on the old site to its new page.
     */
    public function legacyEvent(string $page): RedirectResponse
    {
        $event = Event::active()->where('legacy_path', "other_page/campus_life/{$page}")->firstOrFail();

        return redirect()->route('campus.event', $event->slug, 301);
    }

    /**
     * The three events listed after this one, continuing from the start of the list when it ends.
     *
     * @return Collection<int, Event>
     */
    private function eventsAfter(Event $event): Collection
    {
        $others = Event::active()->whereKeyNot($event->getKey())->get();
        $following = $others->where('sort_order', '>', $event->sort_order);

        return $following->concat($others)->unique('id')->take(3)
            ->load(['photos' => fn ($query) => $query->limit(1)]);
    }
}
