@props(['action', 'buttons' => ['show' => 'Show', 'hide' => 'Hide', 'delete' => 'Delete']])
{{-- Appears with the tick boxes. "buttons" are the actions, explained in initSelection. Each button asks first, then changes every selected row of this page. --}}

<form id="selected-rows" action="{{ $action }}" method="POST" data-select-form hidden class="panel sticky bottom-4 z-10 mt-4 flex flex-wrap items-center justify-between gap-3 px-4 py-3 shadow-lg">
    @csrf
    @method('PATCH')
    <input type="hidden" name="action">
    <div class="flex flex-wrap items-center gap-x-4">
        <p role="status" data-select-count class="font-medium"></p>
        <button type="button" data-select-all class="min-h-10 font-medium text-accent hover:underline">Select all on this page</button>
    </div>
    <div class="flex flex-wrap gap-2">
        <button type="button" data-select-cancel class="admin-btn min-h-10">Cancel</button>
        @foreach ($buttons as $name => $label)
            <button type="button" data-select-action="{{ $name }}" class="admin-btn min-h-10 {{ in_array($name, ['delete', 'purge'], true) ? 'admin-btn-danger' : '' }}">{{ $label }}</button>
        @endforeach
    </div>
</form>
