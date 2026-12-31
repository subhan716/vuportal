<section class="dash-card min-w-0 p-5 md:col-span-4" aria-labelledby="inquiries-heading">
    <div class="flex items-center justify-between gap-4">
        <h2 id="inquiries-heading" class="font-semibold">Latest inquiries</h2>
        <a href="{{ route('admin.inquiries.index') }}" class="shrink-0 font-medium text-accent hover:underline">View all</a>
    </div>
    <ul class="mt-2">
        @forelse ($inquiries as $inquiry)
            <li>
                <a href="{{ route('admin.inquiries.show', $inquiry) }}" class="group flex items-center gap-3 py-2">
                    <span aria-hidden="true" class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-accent-soft font-semibold text-accent">{{ Str::upper(Str::substr($inquiry->name, 0, 1)) }}</span>
                    <span class="min-w-0 flex-1">
                        <span class="flex items-center justify-between gap-2"><span class="truncate font-medium group-hover:text-accent">{{ $inquiry->name }}</span>@if ($inquiry->status === 'new')<span class="shrink-0 rounded-full bg-accent-fill px-2 text-xs leading-5 font-semibold text-white">New</span>@endif</span>
                        <span class="flex gap-2 text-xs text-muted"><span class="shrink-0"><x-admin.time :at="$inquiry->created_at" /></span><span class="truncate">{{ $inquiry->inquiry }}</span></span>
                    </span>
                </a>
            </li>
        @empty
            <li class="py-2 text-muted">No inquiries yet. Messages sent from the Contact page appear here.</li>
        @endforelse
    </ul>
</section>
