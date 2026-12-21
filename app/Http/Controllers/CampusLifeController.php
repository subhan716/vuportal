<?php

namespace App\Http\Controllers;

use App\Models\Achiever;
use App\Models\Event;
use App\Models\FacultyMember;
use App\Models\ImportantDate;

class CampusLifeController extends Controller
{
    public function tour(string $campus)
    {
        return view('pages.campus_life.tour', [
            'campus' => $campus,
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
            'importantDates' => ImportantDate::active()->get(),
        ]);
    }

    public function goldMedalists()
    {
        return view('pages.campus_life.gold_medalists', [
            'achievers' => Achiever::active()->where('type', 'gold_medalist')->paginate(10),
            'importantDates' => ImportantDate::active()->get(),
        ]);
    }

    public function positionHolders()
    {
        return view('pages.campus_life.position_holders', [
            'achievers' => Achiever::active()->where('type', 'position_holder')->paginate(10),
            'importantDates' => ImportantDate::active()->get(),
        ]);
    }

    public function gallery()
    {
        return view('pages.campus_life.gallery', [
            'events' => Event::active()->paginate(10),
            'importantDates' => ImportantDate::active()->get(),
        ]);
    }

    public function event(string $slug)
    {
        $event = Event::with('photos')->where('slug', $slug)->where('is_active', true)->firstOrFail();

        return view('pages.campus_life.event', [
            'event' => $event,
            'importantDates' => ImportantDate::active()->get(),
        ]);
    }
}
