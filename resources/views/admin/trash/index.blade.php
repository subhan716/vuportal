@extends('admin.layouts.app')

@section('title', 'Recently deleted')
@section('page-title', 'Recently deleted')

@section('content')
    <x-admin.banner title="Recently deleted" icon="trash" tone="navy" class="mb-5">
        <p>Deleted items stay here for {{ \App\Services\Trash::DAYS }} days with their photos. After that they are removed for good.</p>
    </x-admin.banner>
    <x-admin.list-tools :list="$list" :selectable="$items->isNotEmpty()" :action="route('admin.trash.index')" label="Search deleted items" />

    @if ($items->isEmpty())
        <x-admin.list-empty :list="$list">Nothing was deleted in the last {{ \App\Services\Trash::DAYS }} days.</x-admin.list-empty>
    @else
        <div data-order-group>
            <div class="dash-card overflow-hidden">
                <table class="w-full table-fixed text-left">
                    <thead class="border-b border-line text-xs text-muted max-md:sr-only">
                        <tr class="[&>th]:px-4 [&>th]:py-2.5 [&>th]:font-medium">
                            <th scope="col">Name</th>
                            <th scope="col" class="w-48">Type</th>
                            <th scope="col" class="w-44">Deleted</th>
                            <th scope="col" class="w-28">Time left</th>
                            <th scope="col" class="w-44"><span class="sr-only">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach ($items as $item)
                            <tr data-label="{{ $item['name'] }}" class="list-row hover:bg-canvas/60 max-md:flex max-md:flex-wrap max-md:items-center max-md:gap-x-3 max-md:gap-y-1 max-md:px-4 max-md:py-3 md:[&>td]:px-4 md:[&>td]:py-2">
                                <td class="font-semibold max-md:w-full">
                                    <div class="flex items-center gap-2">
                                        <label class="row-select -my-1 -ml-2 h-10 w-9 shrink-0 cursor-pointer place-items-center"><input type="checkbox" name="ids[]" value="{{ $item['type'] }}:{{ $item['id'] }}" form="selected-rows" autocomplete="off" aria-label="Select {{ $item['name'] }}" class="h-5 w-5 cursor-pointer accent-accent"></label>
                                        <span class="min-w-0 wrap-anywhere">{{ $item['name'] }}</span>
                                    </div>
                                </td>
                                <td class="text-muted"><span class="flex items-center gap-2"><x-admin.icon :name="$types[$item['type']]['icon']" class="h-4 w-4 shrink-0" /> {{ $types[$item['type']]['label'] }}</span></td>
                                <td class="text-muted"><x-admin.time :at="$item['deleted_at']" /></td>
                                <td><span class="inline-flex min-h-6 items-center rounded-full px-2.5 text-xs font-medium whitespace-nowrap {{ $item['days'] <= 5 ? 'bg-amber-100 text-amber-900' : 'bg-canvas text-muted' }}">{{ $item['days'] }} {{ Str::plural('day', $item['days']) }}</span></td>
                                <td class="max-md:w-full max-md:in-data-selecting:hidden">
                                    <div class="row-actions flex items-center gap-1 md:justify-end">
                                        <form action="{{ route('admin.trash.restore', [$item['type'], $item['id']]) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" aria-label="Restore {{ $item['name'] }}" class="admin-btn"><x-admin.icon name="history" class="h-4 w-4" /> Restore</button>
                                        </form>
                                        <form action="{{ route('admin.trash.destroy', [$item['type'], $item['id']]) }}" method="POST" data-confirm="“{{ $item['name'] }}” and its photos will be removed now. This can't be undone." data-confirm-title="Delete permanently?" data-confirm-action="Delete permanently">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" aria-label="Delete {{ $item['name'] }} permanently" title="Delete permanently" class="icon-btn icon-btn-danger"><x-admin.icon name="trash" /></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <x-admin.select-bar :action="route('admin.trash.selected')" :buttons="['restore' => 'Restore', 'purge' => 'Delete permanently']" />
        </div>
    @endif
    <div class="mt-5">{{ $items->links('vendor.pagination.admin') }}</div>
@endsection
