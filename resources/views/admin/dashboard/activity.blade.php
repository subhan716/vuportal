<section class="panel" aria-labelledby="activity-heading">
    <div class="flex items-center justify-between gap-4 border-b border-line px-4 py-3">
        <h2 id="activity-heading" class="font-semibold">{{ auth()->user()->role === 'super_admin' ? 'Recent activity' : 'Your recent activity' }}</h2>
        @if (auth()->user()->role === 'super_admin')
            <a href="{{ route('admin.activity-logs.index') }}" class="font-medium text-accent hover:underline">View all</a>
        @endif
    </div>
    @forelse ($activity as $entry)
        <div class="border-line px-4 py-2.5 not-last:border-b">
            <p class="wrap-anywhere">{{ $entry->description ?? $entry->action }}</p>
            <p class="text-xs text-muted">{{ $entry->user?->name ?? 'System' }}, <x-admin.time :at="$entry->created_at" /></p>
        </div>
    @empty
        <p class="px-4 py-5 text-muted">No activity yet.</p>
    @endforelse
</section>
