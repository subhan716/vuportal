@if ($inquiries !== null)
    <section class="panel" aria-labelledby="inquiries-heading">
        <div class="flex items-center justify-between gap-4 border-b border-line px-4 py-3">
            <h2 id="inquiries-heading" class="font-semibold">Latest inquiries</h2>
            <a href="{{ route('admin.inquiries.index') }}" class="font-medium text-accent hover:underline">View all</a>
        </div>
        @forelse ($inquiries as $inquiry)
            <a href="{{ route('admin.inquiries.show', $inquiry) }}" class="block border-line px-4 py-3 -outline-offset-2 not-last:border-b hover:bg-canvas/60">
                <p class="flex items-baseline justify-between gap-3">
                    <span class="truncate font-medium">{{ $inquiry->name }}</span>
                    <x-admin.time :at="$inquiry->created_at" class="shrink-0 text-xs text-muted" />
                </p>
                <p class="mt-0.5 line-clamp-2 wrap-anywhere text-muted">{{ $inquiry->inquiry }}</p>
            </a>
        @empty
            <p class="px-4 py-5 text-muted">No inquiries yet. Messages sent from the Contact page appear here.</p>
        @endforelse
    </section>
@endif
