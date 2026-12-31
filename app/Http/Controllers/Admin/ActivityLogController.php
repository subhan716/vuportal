<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use App\Services\AdminList;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ActivityLogController extends Controller
{
    private const int PER_PAGE = 10;

    private const array PERIODS = ['1' => 'Today', '7' => 'Last 7 days', '30' => 'Last 30 days'];

    public function index(Request $request): View
    {
        $list = new AdminList($request, 'activity-logs', [
            'person' => ['label' => 'Person', 'all' => 'Everyone', 'options' => User::orderBy('name')->pluck('name', 'id')->all()],
            'kind' => ['label' => 'Kind of activity', 'all' => 'All activity', 'options' => array_column(ActivityLog::KINDS, 'label', 'key')],
            'period' => ['label' => 'Period', 'all' => 'Any time', 'options' => self::PERIODS],
            'date' => ['label' => 'Date'],
        ]);

        $logs = $list->search(ActivityLog::with('user'), ['description'])
            ->when($list->chosen['person'] ?? null, fn (Builder $query, string $id) => $query->where('user_id', $id))
            ->when($list->chosen['kind'] ?? null, fn (Builder $query, string $kind) => $query->ofKind($kind))
            ->when($list->chosen['period'] ?? null, fn (Builder $query, string $days) => $query->where(
                'created_at', '>=', Carbon::today(config('app.display_timezone'))->subDays((int) $days - 1)->utc(),
            ))
            ->when($list->chosen['date'] ?? null, function (Builder $query, string $date): void {
                $day = Carbon::parse($date, config('app.display_timezone'))->startOfDay();
                $query->where('created_at', '>=', $day->copy()->utc())->where('created_at', '<', $day->copy()->addDay()->utc());
            })
            ->latest('created_at')->latest('id')
            ->paginate(self::PER_PAGE)->withQueryString();

        return view('admin.activity-logs.index', [
            'list' => $list,
            'logs' => $logs,
        ]);
    }
}
