@props(['list', 'action', 'label', 'keep' => [], 'text' => null, 'cards' => false, 'selectable' => false, 'tabs' => null])
{{-- Search and filters above a list. The slot holds the add button. "keep" holds query values that are not filters,
     "text" is the page and section with the headings around the list on the website, and "cards" adds the choice
     between a table and photo cards. "selectable" adds the button that shows a tick box on every row.
     "tabs" names a filter that is shown as tabs somewhere else on the page. --}}

<div class="mb-5 flex flex-wrap items-start justify-between gap-3">
    <form action="{{ $action }}" method="GET" role="search" data-filter-form class="flex min-w-0 flex-1 flex-wrap items-center gap-2 max-sm:basis-full">
        @foreach ($keep as $name => $value)
            <input type="hidden" name="{{ $name }}" value="{{ $value }}">
        @endforeach
        <div class="flex min-w-0 flex-1 gap-2 max-sm:basis-full sm:basis-64 sm:max-w-sm">
            <label for="list-search" class="sr-only">{{ $label }}</label>
            <input id="list-search" type="search" name="search" value="{{ $list->search }}" maxlength="100" placeholder="{{ $label }}" class="admin-input min-h-10 min-w-0 flex-1 py-1.5">
            <button type="submit" class="admin-btn min-h-10">Search</button>
        </div>
        @isset($list->chosen[$tabs])
            <input type="hidden" name="{{ $tabs }}" value="{{ $list->chosen[$tabs] }}">
        @endisset
        @foreach (Arr::except($list->filters, $tabs) as $key => $filter)
            <label for="filter-{{ $key }}" class="sr-only">{{ $filter['label'] }}</label>
            @if (! isset($filter['options']))
                <input id="filter-{{ $key }}" type="date" name="{{ $key }}" value="{{ $list->chosen[$key] ?? '' }}" min="2000-01-01" max="{{ now(config('app.display_timezone'))->toDateString() }}" title="{{ $filter['label'] }}" class="admin-input min-h-10 w-auto min-w-0 py-1.5 max-sm:flex-1 max-sm:basis-2/5">
                @continue
            @endif
            <select id="filter-{{ $key }}" name="{{ $key }}" class="admin-input min-h-10 w-auto min-w-0 py-1.5 max-sm:flex-1 max-sm:basis-2/5">
                <option value="">{{ $filter['all'] }}</option>
                @foreach ($filter['options'] as $value => $option)
                    <option value="{{ $value }}" @selected(($list->chosen[$key] ?? null) === (string) $value)>{{ $option }}</option>
                @endforeach
            </select>
        @endforeach
        @if ($list->isFiltered())
            <a href="{{ $action }}{{ $keep ? '?'.Arr::query($keep) : '' }}" class="inline-flex min-h-10 items-center px-2 font-medium text-accent hover:underline">Clear</a>
        @endif
    </form>
    <div class="flex flex-wrap gap-2">
        @if ($selectable)
            <button type="button" data-select-start aria-pressed="false" class="admin-btn min-h-10 aria-pressed:border-accent aria-pressed:text-accent"><x-admin.icon name="check" class="h-4 w-4" /> Select</button>
        @endif
        @if ($cards)
            <div role="group" aria-label="Show the list as" class="flex rounded-md bg-line p-1">
                @foreach (['table' => 'Table', 'cards' => 'Cards'] as $view => $name)
                    <button type="button" data-view-button="{{ $view }}" title="{{ $name }}" aria-pressed="{{ $view === 'cards' ? 'true' : 'false' }}" class="inline-flex min-h-8 items-center gap-1.5 rounded px-2.5 font-medium text-muted aria-pressed:bg-surface aria-pressed:text-accent aria-pressed:shadow-sm"><x-admin.icon :name="$view" class="h-4 w-4" /> <span class="sm:max-2xl:sr-only">{{ $name }}</span></button>
                @endforeach
            </div>
        @endif
        @if ($text)
            <a href="{{ route('admin.pages.edit', $text) }}" class="admin-btn min-h-10"><x-admin.icon name="edit" class="h-4 w-4" /> Edit headings</a>
        @endif
        {{ $slot }}
    </div>
</div>
