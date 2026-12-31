@php($isSuperAdmin = auth()->user()->role === 'super_admin')
<section @class(['dash-card min-w-0 p-5', 'md:col-span-4' => $inquiries !== null, 'md:col-span-6' => $inquiries === null]) aria-labelledby="activity-heading">
    <div class="flex items-center justify-between gap-4">
        <h2 id="activity-heading" class="font-semibold">{{ $isSuperAdmin ? 'Recent activity' : 'Your recent activity' }}</h2>
        @if ($isSuperAdmin)
            <a href="{{ route('admin.activity-logs.index') }}" class="shrink-0 font-medium text-accent hover:underline">View all</a>
        @endif
    </div>
    <ul class="mt-2">
        @forelse ($activity as $entry)
            <li class="flex items-center gap-3 py-2">
                <span class="kind-{{ $entry->kind() }} kind-chip grid h-9 w-9 shrink-0 place-items-center rounded-full"><x-admin.icon :name="\App\Models\ActivityLog::ICONS[$entry->kind()]" class="h-4 w-4" /></span>
                <div class="min-w-0">
                    <p class="truncate">{{ $entry->description ?? $entry->action }}</p>
                    <p class="truncate text-xs text-muted">{{ $entry->user?->name ?? 'System' }}, <x-admin.time :at="$entry->created_at" /></p>
                </div>
            </li>
        @empty
            <li class="py-2 text-muted">No activity yet.</li>
        @endforelse
    </ul>
</section>
