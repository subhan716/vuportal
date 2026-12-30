@php($isSuperAdmin = auth()->user()->role === 'super_admin')
<section @class(['panel', 'lg:col-span-7' => $inquiries !== null && $content, 'lg:col-span-12' => $inquiries === null || ! $content]) aria-labelledby="activity-heading">
    <div class="flex items-center justify-between gap-4 px-5 pt-5 pb-2">
        <h2 id="activity-heading" class="font-semibold">{{ $isSuperAdmin ? 'Recent activity' : 'Your recent activity' }}</h2>
        @if ($isSuperAdmin)
            <a href="{{ route('admin.activity-logs.index') }}" class="font-medium text-accent hover:underline">View all</a>
        @endif
    </div>
    <ul class="px-5 pb-3">
        @forelse ($activity as $entry)
            <li class="flex items-center gap-3 border-line py-2.5 not-last:border-b">
                <span class="kind-{{ $entry->kind() }} kind-chip grid h-8 w-8 shrink-0 place-items-center rounded-full"><x-admin.icon :name="\App\Models\ActivityLog::ICONS[$entry->kind()]" class="h-4 w-4" /></span>
                <div class="min-w-0 flex-1 sm:flex sm:items-center sm:justify-between sm:gap-4">
                    <p class="line-clamp-2 wrap-anywhere">{{ $entry->description ?? $entry->action }}</p>
                    <p class="shrink-0 text-xs text-muted sm:text-right">{{ $entry->user?->name ?? 'System' }}<span class="sm:hidden">, </span><br class="max-sm:hidden"><x-admin.time :at="$entry->created_at" /></p>
                </div>
            </li>
        @empty
            <li class="py-3 text-muted">No activity yet.</li>
        @endforelse
    </ul>
</section>
