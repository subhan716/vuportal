@props(['event', 'labels'])
{{-- The date of an event, marked while it is still to come or going on --}}

@if ($event->starts_on)
    <p {{ $attributes->class('flex flex-wrap items-center gap-x-3 gap-y-1 text-[15px] text-prose') }}>
        @if ($timing = $event->timing())
            <span class="bg-gold px-2 py-0.5 font-semibold text-ink">{{ $labels->text("event_{$timing}_label") }}</span>
        @endif
        <span>{{ $event->dateLabel() }}</span>
    </p>
@endif
