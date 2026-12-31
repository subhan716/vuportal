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
use App\Services\Trash;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        Trash::removeExpired();

        $user = $request->user();
        $managesContent = $user->hasRole('content_manager');
        $managesInquiries = $user->hasRole('inquiry_officer');

        $statuses = $managesInquiries ? ContactInquiry::toBase()->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status')->map(fn ($total): int => (int) $total) : collect();
        $nextDate = $managesContent ? ImportantDate::nextUpcoming() : null;
        $days = $this->activityByDay($user);

        return view('admin.dashboard', [
            'now' => Carbon::now(config('app.display_timezone')),
            'days' => $days,
            'step' => $this->axisStep(max(array_column($days, 'count'))),
            'ranges' => $managesInquiries ? $this->inquiryRanges() : null,
            'figures' => [
                ...($managesInquiries ? $this->inquiryFigures($statuses, $managesContent) : []),
                ...($managesContent ? $this->contentFigures($nextDate, $managesInquiries) : []),
            ],
            'attention' => [
                ...($managesInquiries ? $this->inquiryTasks($statuses['new'] ?? 0) : []),
                ...($managesContent ? $this->contentTasks($nextDate) : []),
            ],
            'content' => $managesContent ? $this->contentSummary() : [],
            'inquiries' => $managesInquiries ? ContactInquiry::latest()->take(5)->get() : null,
            'activity' => ActivityLog::with('user')
                ->when($user->role !== 'super_admin', fn ($query) => $query->where('user_id', $user->id))
                ->latest('created_at')
                ->take(5)
                ->get(),
        ]);
    }

    /**
     * Inquiries received in the last 14 days, 30 days and 12 months, each compared with the same time before it.
     *
     * @return array<string, array{name: string, heading: string, total: int, comparison: string, step: int, columns: list<array{label: string, count: int}>}>
     */
    private function inquiryRanges(): array
    {
        $now = Carbon::now(config('app.display_timezone'));
        $received = ContactInquiry::where('created_at', '>=', $now->copy()->startOfMonth()->subMonths(23)->utc())
            ->toBase()->pluck('created_at')
            ->map(fn (string $time): Carbon => Carbon::parse($time, 'UTC')->setTimezone($now->getTimezone()));

        return [
            '14d' => $this->inquiryRange($received, $now, 'day', 14, '14 days'),
            '30d' => $this->inquiryRange($received, $now, 'day', 30, '30 days'),
            '12m' => $this->inquiryRange($received, $now, 'month', 12, '12 months'),
        ];
    }

    /**
     * @param  Collection<int, Carbon>  $received
     * @param  'day'|'month'  $unit
     * @return array{name: string, heading: string, total: int, comparison: string, step: int, columns: list<array{label: string, count: int}>}
     */
    private function inquiryRange(Collection $received, Carbon $now, string $unit, int $length, string $name): array
    {
        $start = $now->copy()->startOf($unit)->sub($unit, $length - 1);
        $format = $unit === 'day' ? 'j M' : 'M Y';
        $counts = $received->filter(fn (Carbon $time): bool => $time->gte($start))->countBy(fn (Carbon $time): string => $time->format($format));

        $columns = array_map(function (int $place) use ($start, $unit, $format, $counts): array {
            $label = $start->copy()->add($unit, $place)->format($format);

            return ['label' => $label, 'count' => $counts->get($label, 0)];
        }, range(0, $length - 1));

        // Today or this month is not over yet, so the time before it ends at the same moment.
        $from = $start->copy()->sub($unit, $length);
        $until = $unit === 'day' ? $now->copy()->subDays($length) : $now->copy()->subMonthsNoOverflow($length);
        $before = $received->filter(fn (Carbon $time): bool => $time->gte($from) && $time->lte($until))->count();
        $total = array_sum(array_column($columns, 'count'));

        return [
            'name' => $name,
            'heading' => Str::ucfirst($unit),
            'total' => $total,
            'comparison' => match (true) {
                $before === 0 && $total === 0 => "None in the last {$name}",
                $before === 0 => "None in the {$name} before",
                $total === $before => "The same as the {$name} before",
                default => number_format(abs($total - $before)).($total > $before ? ' more' : ' fewer')." than the {$name} before",
            },
            'step' => $this->axisStep(max(array_column($columns, 'count'))),
            'columns' => $columns,
        ];
    }

    /**
     * Actions of each of the last 14 days, split by kind.
     *
     * @return list<array{label: string, count: int, kinds: array<string, int>}>
     */
    private function activityByDay(User $user): array
    {
        $today = Carbon::today(config('app.display_timezone'));
        $logs = ActivityLog::query()
            ->when($user->role !== 'super_admin', fn ($query) => $query->where('user_id', $user->id))
            ->where('created_at', '>=', $today->copy()->subDays(13)->utc())
            ->get(['action', 'created_at'])
            ->groupBy(fn (ActivityLog $log): string => $log->localTime()->toDateString());

        return collect(range(13, 0))->map(function (int $ago) use ($logs, $today): array {
            $day = $today->copy()->subDays($ago);
            $entries = $logs->get($day->toDateString(), collect());

            return ['label' => $day->format('j M'), 'count' => $entries->count(), 'kinds' => $entries->countBy(fn (ActivityLog $log): string => $log->kind())->all()];
        })->all();
    }

    /**
     * The round number between two lines of the chart, so that four lines are enough.
     */
    private function axisStep(int $highest): int
    {
        for ($size = 1; ; $size *= 10) {
            foreach ([1, 2, 5] as $digit) {
                if ($digit * $size * 4 >= $highest) {
                    return $digit * $size;
                }
            }
        }
    }

    /**
     * @param  Collection<string, int>  $statuses
     * @return list<array{label: string, value: string, note: string, icon: string, url: string}>
     */
    private function inquiryFigures(Collection $statuses, bool $isShort): array
    {
        $new = $statuses['new'] ?? 0;
        $figures = [['label' => 'New inquiries', 'value' => number_format($new), 'note' => number_format($statuses->sum()).' received in total', 'icon' => 'inbox', 'url' => route('admin.inquiries.index', ['status' => 'new'])]];

        if ($isShort) {
            return $figures;
        }

        $monthStart = Carbon::now(config('app.display_timezone'))->startOfMonth();

        return [
            ...$figures,
            ['label' => 'In progress', 'value' => number_format($statuses['in_progress'] ?? 0), 'note' => 'Being handled', 'icon' => 'edit', 'url' => route('admin.inquiries.index', ['status' => 'in_progress'])],
            ['label' => 'Resolved', 'value' => number_format($statuses['resolved'] ?? 0), 'note' => 'Finished', 'icon' => 'check', 'url' => route('admin.inquiries.index', ['status' => 'resolved'])],
            ['label' => 'This month', 'value' => number_format(ContactInquiry::where('created_at', '>=', $monthStart->copy()->utc())->count()), 'note' => 'Received since '.$monthStart->format('j F'), 'icon' => 'calendar', 'url' => route('admin.inquiries.index')],
        ];
    }

    /**
     * @return list<array{label: string, value: string, note: string, icon: string, url: string}>
     */
    private function contentFigures(?ImportantDate $nextDate, bool $isShort): array
    {
        $events = Event::where('is_active', true)->count();
        $hidden = Event::count() - $events;
        $announcements = Announcement::where('is_active', true)->count();

        return [
            ['label' => 'Published events', 'value' => number_format($events), 'note' => $hidden > 0 ? number_format($hidden).' more hidden' : 'None hidden', 'icon' => 'camera', 'url' => route('admin.events.index')],
            ['label' => 'Event photos', 'value' => number_format(EventPhoto::count()), 'note' => 'In the event galleries', 'icon' => 'image', 'url' => route('admin.events.index')],
            ...($isShort ? [] : [['label' => 'Announcements', 'value' => number_format($announcements), 'note' => 'Turned on', 'icon' => 'megaphone', 'url' => route('admin.announcements.index')]]),
            ['label' => 'Next important date', 'value' => $nextDate?->calendarDate()->format('j M') ?? 'None', 'note' => $nextDate?->title ?? 'Every date has passed', 'icon' => 'calendar', 'url' => route('admin.important-dates.index')],
        ];
    }

    /**
     * @return list<array{text: string, action: string, url: string}>
     */
    private function inquiryTasks(int $new): array
    {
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
    private function contentTasks(?ImportantDate $nextDate): array
    {
        $tasks = [];

        if ($nextDate === null) {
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
     * @return list<array{label: string, icon: string, published: int, hidden: int, index: string}>
     */
    private function contentSummary(): array
    {
        return collect([
            'Homepage slides' => [Slider::class, 'sliders', 'image'],
            'Important dates' => [ImportantDate::class, 'important-dates', 'calendar'],
            'Announcements' => [Announcement::class, 'announcements', 'megaphone'],
            'Events' => [Event::class, 'events', 'camera'],
            'Courses' => [Course::class, 'courses', 'book'],
            'Medalists and positions' => [Achiever::class, 'achievers', 'award'],
            'Graduate stories' => [SuccessStory::class, 'success-stories', 'quote'],
            'Faculty and staff' => [FacultyMember::class, 'faculty', 'users'],
        ])->map(function (array $type, string $label): array {
            [$model, $route, $icon] = $type;
            $published = $model::where('is_active', true)->count();

            return [
                'label' => $label,
                'icon' => $icon,
                'published' => $published,
                'hidden' => $model::count() - $published,
                'index' => route("admin.{$route}.index"),
            ];
        })->values()->all();
    }
}
