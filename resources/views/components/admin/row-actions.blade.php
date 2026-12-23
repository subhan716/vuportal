@props(['edit', 'destroy', 'label', 'confirm', 'title'])

<div class="flex gap-2 max-sm:w-full max-sm:pl-[3.25rem]">
    <a href="{{ $edit }}" aria-label="Edit {{ $label }}" class="admin-btn min-h-10">Edit</a>
    <form action="{{ $destroy }}" method="POST" data-confirm="{{ $confirm }}" data-confirm-title="{{ $title }}">
        @csrf
        @method('DELETE')
        <button type="submit" aria-label="Delete {{ $label }}" class="admin-btn min-h-10 text-red-700">Delete</button>
    </form>
</div>
