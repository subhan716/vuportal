<div class="flex shrink-0 items-center gap-1 in-[li]:max-sm:flex-col">
    <a href="{{ route('admin.important-dates.edit', $item) }}" aria-label="Edit {{ $item->title }}" title="Edit" class="icon-btn"><x-admin.icon name="edit" /></a>
    <form action="{{ route('admin.important-dates.destroy', $item) }}" method="POST" data-confirm="“{{ $item->title }}” will be removed from the website." data-confirm-title="Delete this {{ $item->date_label ? 'date' : 'link' }}?">
        @csrf
        @method('DELETE')
        <button type="submit" aria-label="Delete {{ $item->title }}" title="Delete" class="icon-btn icon-btn-danger"><x-admin.icon name="trash" /></button>
    </form>
</div>
