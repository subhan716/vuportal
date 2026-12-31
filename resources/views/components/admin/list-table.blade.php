@props(['list', 'items', 'name', 'heading', 'columns' => [], 'cards' => null])
{{-- A page of an admin list, as a table on computers and cards on phones. "name" is the list's route name,
     "columns" maps each extra column to its width, and the slot holds one x-admin.list-row per item. "cards"
     is the kind of card, "wide" or "compact", in a list that can also be shown as photo cards. --}}

@php($isSortable = ! $list->isFiltered() && $items->total() > 1)
@php($widths = [...($isSortable ? ['2.25rem', '2rem'] : []), 'minmax(0,1fr)', ...array_values($columns), '6rem', '7rem'])
<div data-order-group @if ($cards) data-view="cards" data-shape="{{ $cards }}" @endif style="--columns: {{ implode(' ', $widths) }}; --select-columns: {{ implode(' ', $isSortable ? $widths : ['2.25rem', ...$widths]) }}">
    @if ($cards)
        {{-- Runs before the list is painted, so that it does not jump --}}
        <script>
            try {
                if (localStorage.getItem('admin-list-view') === 'table') {
                    document.currentScript.parentElement.dataset.view = 'table';
                    document.querySelectorAll('[data-view-button]').forEach((button) => button.setAttribute('aria-pressed', String(button.dataset.viewButton === 'table')));
                }
            } catch {}
        </script>
    @endif
    @if ($list->isFiltered() && $items->total() > 1)
        <p class="mb-3 text-muted">Clear the search and filters to change the order.</p>
    @endif
    <div class="list-frame dash-card">
        <div aria-hidden="true" class="list-head hidden grid-cols-(--columns) items-center gap-x-3 border-b border-line px-3 py-2.5 text-xs font-medium text-muted md:grid">
            @if ($isSortable)
                <span class="col-span-2">Order</span>
            @else
                <span class="select-head"></span>
            @endif
            @foreach ([$heading, ...array_keys($columns), 'Status'] as $label)
                <span>{{ $label }}</span>
            @endforeach
        </div>
        <ol @if ($isSortable) data-sortable data-first="{{ $items->firstItem() }}" @endif class="divide-y divide-line">
            {{ $slot }}
        </ol>
    </div>
    <x-admin.select-bar :action="route('admin.lists.selected', $name)" />
    @if ($isSortable)
        <x-admin.order-bar :action="route('admin.lists.order', $name)" />
    @endif
    <div class="mt-5">{{ $items->links('vendor.pagination.admin') }}</div>
</div>
