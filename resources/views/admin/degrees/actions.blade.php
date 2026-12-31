<a href="{{ route("admin.{$route}.edit", $item) }}" aria-label="Edit {{ $item->name }}" title="Edit" class="icon-btn max-sm:hidden"><x-admin.icon name="edit" /></a>
<form action="{{ route("admin.{$route}.destroy", $item) }}" method="POST" data-trash data-confirm="{{ \App\Services\Trash::NOTICE }}" data-confirm-title="Delete “{{ $item->name }}”?">
    @csrf
    @method('DELETE')
    <button type="submit" aria-label="Delete {{ $item->name }}" title="Delete" class="icon-btn icon-btn-danger"><x-admin.icon name="trash" /></button>
</form>
