@props(['query' => ''])

<form action="{{ route('search') }}" method="GET" role="search" {{ $attributes->class('flex max-w-2xl flex-wrap gap-3 sm:flex-nowrap') }}>
    <label for="page-search" class="sr-only">Search programs, courses, people, events and pages</label>
    <input id="page-search" type="search" name="query" value="{{ $query }}" maxlength="100" placeholder="Programs, people or events" class="form-field">
    <button type="submit" class="btn shrink-0 cursor-pointer bg-ink text-white hover:bg-vu">Search <x-arrow /></button>
</form>
