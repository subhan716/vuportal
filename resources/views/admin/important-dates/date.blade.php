{{-- One date with its calendar leaf. "compact" is for the dates that have passed. --}}
<li @class(['flex items-center gap-4 rounded-xl p-3', 'border border-line' => ! $compact, 'bg-canvas' => $compact])>
    @if ($item->calendarDate())
        <x-admin.date-leaf :date="$item->calendarDate()" :passed="$compact" />
    @endif
    <div class="min-w-0 flex-1">
        <p class="font-semibold wrap-break-word">{{ $item->title }}</p>
        <p class="text-muted">{{ $item->countdown() ?? $item->date_label }}</p>
        @if ($item->url)
            <p class="truncate text-xs text-muted">{{ $item->url }}</p>
        @endif
        @unless ($item->is_active)
            <span class="mt-1 inline-block rounded-full bg-amber-100 px-2 text-xs leading-5 font-medium text-amber-900">Hidden</span>
        @endunless
    </div>
    @include('admin.important-dates.actions')
</li>
