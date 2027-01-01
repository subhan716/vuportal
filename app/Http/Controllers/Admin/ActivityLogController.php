<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use App\Services\AdminList;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    private const int PER_PAGE = 10;

    public function index(Request $request): View
    {
        $list = new AdminList($request, 'activity-logs', [
            'person' => ['label' => 'Person', 'all' => 'Everyone', 'options' => User::orderBy('name')->pluck('name', 'id')->all()],
            'kind' => ['label' => 'Kind of activity', 'all' => 'All activity', 'options' => array_column(ActivityLog::KINDS, 'label', 'key')],
            ...AdminList::DATES,
        ]);

        $logs = $list->inPeriod($list->search(ActivityLog::with('user'), ['description']))
            ->when($list->chosen['person'] ?? null, fn (Builder $query, string $id) => $query->where('user_id', $id))
            ->when($list->chosen['kind'] ?? null, fn (Builder $query, string $kind) => $query->ofKind($kind))
            ->latest('created_at')->latest('id')
            ->paginate(self::PER_PAGE)->withQueryString();

        return view('admin.activity-logs.index', [
            'list' => $list,
            'logs' => $logs,
        ]);
    }
}
