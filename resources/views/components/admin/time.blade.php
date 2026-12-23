@props(['at'])
{{-- A moment in Pakistan time: "Today, 3:10 PM", "Yesterday, 3:10 PM", "21 Dec, 3:10 PM", with the year when it is not this one --}}

@php($local = $at->copy()->setTimezone(config('app.display_timezone')))
<time datetime="{{ $local->toIso8601String() }}" {{ $attributes->class('whitespace-nowrap') }}>{{ match (true) { $local->isToday() => 'Today', $local->isYesterday() => 'Yesterday', $local->isCurrentYear() => $local->format('j M'), default => $local->format('j M Y') } }}, {{ $local->format('g:i A') }}</time>
