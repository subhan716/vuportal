<ul class="border-b border-rule">
    @foreach ($dates as $date)
        @php($isPast = $date->calendarDate()->lt(today('Asia/Karachi')))
        <li class="grid grid-cols-[7.5rem_1fr] gap-4 border-t border-rule py-3 text-base">
            <time datetime="{{ $date->calendarDate()->toDateString() }}" class="{{ $isPast ? 'text-prose' : 'font-semibold text-vu' }}">{{ $date->calendarDate()->format('j M Y') }}</time>
            <span class="{{ $isPast ? 'text-prose' : 'text-ink' }}">{{ $date->title }}{{ $isPast ? ' (passed)' : '' }}</span>
        </li>
    @endforeach
</ul>
