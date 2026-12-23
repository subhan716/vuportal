@aware(['list', 'items', 'name'])
@props(['item', 'index', 'label', 'detail' => null, 'summary' => null, 'cells' => [], 'view' => null, 'first', 'confirm'])
{{-- "detail" is the line under the label, "summary" replaces the extra columns on phones, "view" is the public page,
     "first" says what being first means, and "confirm" what deleting does. The slot holds the photo. --}}

@php($isSortable = ! $list->isFiltered() && $items->total() > 1)
@php($place = $items->firstItem() + $index)
@php($edit = route("admin.{$name}.edit", $item))
<li data-id="{{ $item->id }}" data-label="{{ $label }}" class="{{ $isSortable ? 'grid-cols-[2.25rem_minmax(0,1fr)_auto]' : 'grid-cols-[minmax(0,1fr)_auto]' }} grid items-center gap-x-3 bg-white px-3 py-2 first:rounded-t-lg last:rounded-b-lg hover:bg-canvas/60 md:grid-cols-(--columns) md:first:rounded-t-none">
    @if ($isSortable)
        <button type="button" data-drag aria-label="Move {{ $label }}. Drag, or use the up and down arrow keys." title="Drag to change the order" class="grid h-10 w-9 cursor-grab touch-none place-items-center rounded text-muted hover:bg-canvas hover:text-ink"><x-admin.icon name="grip" /></button>
        <span data-place class="text-muted tabular-nums max-md:hidden">{{ $place }}</span>
    @endif
    <div class="flex min-h-11 min-w-0 items-center gap-3">
        @if ($slot->isNotEmpty())
            <div class="h-11 w-16 shrink-0 overflow-hidden rounded bg-canvas {{ $item->is_active ? '' : 'opacity-50' }}">{{ $slot }}</div>
        @endif
        <div class="min-w-0">
            <a href="{{ $edit }}" draggable="false" class="font-semibold hover:text-accent hover:underline md:block md:truncate">{{ $label }}</a>
            @if ($detail)
                <p class="text-muted md:truncate">{{ $detail }}</p>
            @endif
            @if ($summary)
                <p class="wrap-anywhere text-muted md:hidden">{{ $summary }}</p>
            @endif
            <div class="mt-1.5 md:hidden"><x-admin.status-toggle :action="route('admin.lists.status', [$name, $item->id])" :label="$label" :active="$item->is_active" /></div>
        </div>
    </div>
    @foreach ($cells as $cell)
        <p class="truncate text-muted tabular-nums max-md:hidden" @if (is_string($cell)) title="{{ $cell }}" @endif>{{ $cell }}</p>
    @endforeach
    <div class="max-md:hidden"><x-admin.status-toggle :action="route('admin.lists.status', [$name, $item->id])" :label="$label" :active="$item->is_active" /></div>
    <div class="flex items-center justify-end gap-1 max-md:self-start">
        <a href="{{ $edit }}" aria-label="Edit {{ $label }}" class="admin-btn max-md:hidden">Edit</a>
        <details data-menu class="relative">
            <summary aria-label="More actions for {{ $label }}" class="grid h-10 w-10 list-none place-items-center rounded-md text-muted hover:bg-canvas hover:text-ink"><x-admin.icon name="more" /></summary>
            <div class="panel absolute right-0 z-10 mt-1 w-52 p-1 shadow-lg">
                <a href="{{ $edit }}" class="menu-item md:hidden">Edit</a>
                @if ($view && $item->is_active)
                    <a href="{{ $view }}" target="_blank" class="menu-item">Open on the website</a>
                @endif
                @if ($isSortable && $place > 1)
                    <form action="{{ route('admin.lists.top', [$name, $item->id]) }}" method="POST" data-confirm-safe data-confirm="“{{ $label }}” will be {{ $first }}." data-confirm-title="Move to the top?" data-confirm-action="Move to top">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="menu-item">Move to the top</button>
                    </form>
                @endif
                <form action="{{ route("admin.{$name}.destroy", $item) }}" method="POST" class="mt-1 border-t border-line pt-1 first:mt-0 first:border-0 first:pt-0" data-confirm="{{ $confirm }} To take it off the website for a while, hide it instead." data-confirm-title="Delete “{{ $label }}”?">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="menu-item text-red-700">Delete</button>
                </form>
            </div>
        </details>
    </div>
</li>
