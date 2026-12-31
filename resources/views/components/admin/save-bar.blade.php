@props(['cancel', 'label'])
{{-- Stays at the bottom of the screen while its form is longer than the screen --}}

<div class="sticky bottom-0 z-10 -mx-4 mt-6 flex items-center justify-end gap-2 border-t border-line bg-surface px-4 py-3 sm:-mx-6 sm:px-6 lg:mx-0 lg:mb-4 lg:rounded-lg lg:border lg:px-5 lg:shadow-sm">
    <p data-unsaved role="status" class="mr-auto min-w-0 text-muted"></p>
    <a href="{{ $cancel }}" class="admin-btn min-h-10">Cancel</a>
    <button type="submit" class="admin-btn admin-btn-primary min-h-10">{{ $label }}</button>
</div>
