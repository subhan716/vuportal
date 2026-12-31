@php($total = array_sum(array_column($days, 'count')))
<section @class(['dash-card series-activity min-w-0 p-5', 'md:col-span-5' => $ranges !== null, 'md:col-span-12' => $ranges === null]) aria-labelledby="activity-chart-heading">
    <h2 id="activity-chart-heading" class="flex min-h-10 items-center font-semibold">{{ auth()->user()->role === 'super_admin' ? 'Admin activity' : 'Your activity' }}</h2>
    <p class="flex flex-wrap items-baseline gap-x-2">
        <span class="text-3xl font-bold tracking-tight">{{ number_format($total) }}</span>
        <span class="text-muted">{{ Str::plural('action', $total) }} in the last 14 days</span>
    </p>
    @include('admin.dashboard.area', ['id' => 'activity', 'columns' => $days, 'unit' => 'action', 'heading' => 'Day', 'sparse' => 2, 'kinds' => array_column(\App\Models\ActivityLog::KINDS, 'label', 'key')])
</section>
