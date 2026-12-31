@props(['list'])
{{-- The slot says what to show when the list has nothing in it at all --}}

<p class="dash-card p-8 text-center text-muted">{{ $list->isFiltered() ? 'Nothing matches your search and filters.' : $slot }}</p>
