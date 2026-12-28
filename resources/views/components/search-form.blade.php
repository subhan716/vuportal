@props(['query' => ''])

<form action="{{ route('search') }}" method="GET" role="search" data-suggest="{{ route('search.suggestions', [], false) }}" data-suggest-all="{{ $labels->text('search_all') }}" {{ $attributes->class('relative flex max-w-2xl flex-wrap gap-3 sm:flex-nowrap') }}>
    <label for="page-search" class="sr-only">Search programs, courses, people, events and pages</label>
    <input id="page-search" type="search" name="query" value="{{ $query }}" maxlength="100" autocomplete="off" placeholder="{{ $labels->text('search_placeholder') }}" class="form-field">
    <button type="submit" class="btn shrink-0 cursor-pointer bg-ink text-white hover:bg-vu">{{ $labels->text('search_button') }} <x-arrow /></button>
</form>
