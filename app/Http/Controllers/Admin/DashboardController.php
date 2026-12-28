<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Achiever;
use App\Models\ActivityLog;
use App\Models\Announcement;
use App\Models\ContactInquiry;
use App\Models\Course;
use App\Models\Event;
use App\Models\EventPhoto;
use App\Models\FacultyMember;
use App\Models\ImportantDate;
use App\Models\Slider;
use App\Models\SuccessStory;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $managesContent = $user->hasRole('content_manager');
        $managesInquiries = $user->hasRole('inquiry_officer');

        return view('admin.dashboard', [
            'days' => $this->activityByDay($user),
            'figures' => [
                ...($managesInquiries ? [['label' => 'New inquiries', 'value' => ContactInquiry::where('status', 'new')->count(), 'url' => route('admin.inquiries.index', ['status' => 'new'])]] : []),
                ...($managesInquiries ? [['label' => 'All inquiries', 'value' => ContactInquiry::count(), 'url' => route('admin.inquiries.index')]] : []),
                ...($managesContent ? [
                    ['label' => 'Published events', 'value' => Event::where('is_active', true)->count(), 'url' => route('admin.events.index')],
                    ['label' => 'Event photos', 'value' => EventPhoto::count(), 'url' => route('admin.events.index')],
                ] : []),
            ],
            'attention' => [
                ...($managesInquiries ? $this->inquiryTasks() : []),
                ...($managesContent ? $this->contentTasks() : []),
            ],
            'content' => $managesContent ? $this->contentSummary() : [],
            'inquiries' => $managesInquiries ? ContactInquiry::latest()->take(5)->get() : null,
            'activity' => ActivityLog::with('user')
                ->when($user->role !== 'super_admin', fn ($query) => $query->where('user_id', $user->id))
                ->latest('created_at')
                ->take(6)
                ->get(),
        ]);
    }

    /**
     * @return list<array{label: string, count: int}>
     */
    private function activityByDay(User $user): array
    {
        $today = Carbon::today(config('app.display_timezone'));
        $counts = ActivityLog::query()
            ->when($user->role !== 'super_admin', fn ($query) => $query->where('user_id', $user->id))
            ->where('created_at', '>=', $today->copy()->subDays(13)->utc())
            ->get(['created_at'])
            ->countBy(fn (ActivityLog $log): string => $log->localTime()->toDateString());

        return collect(range(13, 0))->map(function (int $ago) use ($counts, $today): array {
            $day = $today->copy()->subDays($ago);

            return ['label' => $day->format('j M'), 'count' => $counts->get($day->toDateString(), 0)];
        })->all();
    }

    /**
     * @return list<array{text: string, action: string, url: string}>
     */
    private function inquiryTasks(): array
    {
        $new = ContactInquiry::where('status', 'new')->count();

        return $new === 0 ? [] : [[
            'text' => $new.' new '.Str::plural('inquiry', $new).' waiting for a reply',
            'action' => 'Open inquiries',
            'url' => route('admin.inquiries.index', ['status' => 'new']),
        ]];
    }

    /**
     * Gaps that visitors can see on the public site.
     *
     * @return list<array{text: string, action: string, url: string}>
     */
    private function contentTasks(): array
    {
        $tasks = [];

        if (ImportantDate::nextUpcoming() === null) {
            $tasks[] = [
                'text' => 'No upcoming important dates. Every date on the website has passed.',
                'action' => 'Add a date',
                'url' => route('admin.important-dates.create'),
            ];
        }

        foreach (Course::active()->doesntHave('modules')->get() as $course) {
            $tasks[] = [
                'text' => $course->title.' has no course outline',
                'action' => 'Add outline',
                'url' => route('admin.courses.edit', $course),
            ];
        }

        $withoutPhotos = Event::active()->doesntHave('photos')->count();
        if ($withoutPhotos > 0) {
            $tasks[] = [
                'text' => $withoutPhotos.' published '.Str::plural('event', $withoutPhotos).' without gallery photos',
                'action' => 'Open events',
                'url' => route('admin.events.index'),
            ];
        }

        return $tasks;
    }

    /**
     * Published and hidden totals for every kind of content.
     *
     * @return list<array{label: string, published: int, hidden: int, index: string, create: string}>
     */
    private function contentSummary(): array
    {
        return collect([
            'Homepage slides' => [Slider::class, 'sliders'],
            'Important dates' => [ImportantDate::class, 'important-dates'],
            'Announcements' => [Announcement::class, 'announcements'],
            'Events' => [Event::class, 'events'],
            'Courses' => [Course::class, 'courses'],
            'Medalists and positions' => [Achiever::class, 'achievers'],
            'Graduate stories' => [SuccessStory::class, 'success-stories'],
            'Faculty and staff' => [FacultyMember::class, 'faculty'],
        ])->map(function (array $type, string $label): array {
            [$model, $route] = $type;
            $published = $model::where('is_active', true)->count();

            return [
                'label' => $label,
                'published' => $published,
                'hidden' => $model::count() - $published,
                'index' => route("admin.{$route}.index"),
                'create' => route("admin.{$route}.create"),
            ];
        })->values()->all();
    }
}
