@props(['action'])
{{-- Appears once rows have been dragged. Nothing is stored until Save order. --}}

<form action="{{ $action }}" method="POST" data-order-form hidden {{ $attributes->class('panel sticky bottom-4 z-10 mt-4 flex flex-wrap items-center justify-between gap-3 px-4 py-3 shadow-lg') }}>
    @csrf
    @method('PUT')
    <p role="status" data-order-status></p>
    <div class="flex gap-2">
        <button type="button" data-order-cancel class="admin-btn min-h-10">Cancel</button>
        <button type="submit" class="admin-btn admin-btn-primary min-h-10">Save order</button>
    </div>
</form>
