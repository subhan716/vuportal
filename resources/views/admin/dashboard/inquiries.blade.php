@php($all = $statuses->sum())
<section class="panel lg:col-span-5" aria-labelledby="inquiries-heading">
    <div class="flex items-center justify-between gap-4 px-5 pt-5">
        <h2 id="inquiries-heading" class="font-semibold">Latest inquiries</h2>
        <a href="{{ route('admin.inquiries.index') }}" class="font-medium text-accent hover:underline">View all</a>
    </div>
    @if ($all > 0)
        <div data-chart class="border-b border-line px-5 pt-4 pb-4">
            <div aria-hidden="true" class="chart-bar flex h-2 gap-0.5 overflow-hidden rounded-full">
                @foreach (['new' => 'bg-accent', 'in_progress' => 'bg-amber-600', 'resolved' => 'bg-emerald-600'] as $status => $color)
                    @if ($statuses[$status] ?? 0)
                        <span class="{{ $color }}" style="flex: {{ $statuses[$status] }} 1 0"></span>
                    @endif
                @endforeach
            </div>
            <ul class="mt-3 flex flex-wrap gap-x-4 gap-y-1">
                @foreach (['new' => 'bg-accent', 'in_progress' => 'bg-amber-600', 'resolved' => 'bg-emerald-600'] as $status => $color)
                    <li><a href="{{ route('admin.inquiries.index', ['status' => $status]) }}" class="flex items-center gap-1.5 text-muted hover:text-ink hover:underline"><span class="{{ $color }} h-2.5 w-2.5 rounded-xs"></span>{{ \App\Models\ContactInquiry::STATUSES[$status] }} {{ $statuses[$status] ?? 0 }}</a></li>
                @endforeach
            </ul>
        </div>
    @endif
    @forelse ($inquiries as $inquiry)
        <a href="{{ route('admin.inquiries.show', $inquiry) }}" class="block border-line px-5 py-3 -outline-offset-2 not-last:border-b hover:bg-canvas/60">
            <span class="flex items-center justify-between gap-3">
                <span class="truncate font-medium">{{ $inquiry->name }}</span>
                <x-admin.inquiry-status :status="$inquiry->status" />
            </span>
            <span class="mt-0.5 line-clamp-2 wrap-anywhere text-muted">{{ $inquiry->inquiry }}</span>
            <x-admin.time :at="$inquiry->created_at" class="mt-1 block text-xs text-muted" />
        </a>
    @empty
        <p class="px-5 pt-2 pb-5 text-muted">No inquiries yet. Messages sent from the Contact page appear here.</p>
    @endforelse
</section>
