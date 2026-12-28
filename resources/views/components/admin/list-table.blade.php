@props(['list', 'items', 'name', 'heading', 'columns' => []])
{{-- A page of an admin list, as a table on computers and cards on phones. "name" is the list's route name,
     "columns" maps each extra column to its width, and the slot holds one x-admin.list-row per item. --}}

@php($isSortable = ! $list->isFiltered() && $items->total() > 1)
@php($widths = [...($isSortable ? ['2.25rem', '2rem'] : []), 'minmax(0,1fr)', ...array_values($columns), '6rem', '7rem'])
<div data-order-group style="--columns: {{ implode(' ', $widths) }}">
    @if ($list->isFiltered() && $items->total() > 1)
        <p class="mb-3 text-muted">Clear the search and filters to change the order.</p>
    @endif
    <div class="panel">
        <div aria-hidden="true" class="hidden grid-cols-(--columns) items-center gap-x-3 border-b border-line px-3 py-2.5 text-xs font-medium text-muted md:grid">
            @if ($isSortable)
                <span class="col-span-2">Order</span>
            @endif
            @foreach ([$heading, ...array_keys($columns), 'Status'] as $label)
                <span>{{ $label }}</span>
            @endforeach
        </div>
        <ol @if ($isSortable) data-sortable data-first="{{ $items->firstItem() }}" @endif class="divide-y divide-line">
            {{ $slot }}
        </ol>
    </div>
    @if ($isSortable)
        <x-admin.order-bar :action="route('admin.lists.order', $name)" />
    @endif
    <div class="mt-5">{{ $items->links('vendor.pagination.admin') }}</div>
</div>
