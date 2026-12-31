@props(['date' => null, 'passed' => false])
{{-- A date as a leaf of a calendar. Without a date it waits for one to be chosen in the form. --}}

<span {{ $attributes->class(['date-leaf', 'date-leaf-passed' => $passed]) }}>
    <span data-leaf="month" class="date-leaf-month">{{ $date?->format('M') ?? 'Month' }}</span>
    <span data-leaf="day" class="date-leaf-day">{{ $date?->format('j') ?? '?' }}</span>
    <span data-leaf="year" class="date-leaf-year">{{ $date?->format('Y') ?? 'Year' }}</span>
</span>
