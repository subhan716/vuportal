<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\ContactInquiry;
use App\Models\Event;
use App\Models\EventPhoto;
use App\Models\ImportantDate;
use App\Models\Slider;
use App\Models\SuccessStory;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'stats' => [
                'sliders' => Slider::count(),
                'important_dates' => ImportantDate::count(),
                'events' => Event::count(),
                'event_photos' => EventPhoto::count(),
                'success_stories' => SuccessStory::count(),
                'pending_inquiries' => ContactInquiry::where('status', 'new')->count(),
            ],
            'recentInquiries' => ContactInquiry::latest()->take(5)->get(),
            'recentLogs' => ActivityLog::with('user')->latest('created_at')->take(8)->get(),
        ]);
    }
}
