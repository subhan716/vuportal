@extends('admin.layouts.app')

@section('title', 'Homepage slides')
@section('page-title', 'Homepage')

@section('content')
<x-admin.page-editor editor="home" current="slides">
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-lg font-bold">Slides</h2>
            <p class="text-muted">The slideshow at the top of the homepage, in the order it plays.</p>
        </div>
        <a href="{{ route('admin.sliders.create') }}" class="admin-btn admin-btn-primary min-h-10"><x-admin.icon name="plus" class="h-4 w-4" /> Add slide</a>
    </div>

    @if ($sliders->isEmpty())
        <p class="dash-card p-8 text-center text-muted">There are no slides, so the homepage shows the headline on a plain dark background.</p>
    @else
        @php($isSortable = $sliders->count() > 1)
        <div data-order-group data-view="cards" data-shape="slide">
            <div class="list-frame">
                <ol @if ($isSortable) data-sortable data-first="1" @endif>
                    @foreach ($sliders as $slider)
                        <li data-id="{{ $slider->id }}" data-label="{{ $slider->title }}" class="list-row grid">
                            @if ($isSortable)
                                <x-admin.drag-handle :label="$slider->title" />
                                <span data-place class="row-place tabular-nums">{{ $loop->iteration }}</span>
                            @endif
                            <div class="row-main flex min-w-0">
                                <div class="row-photo overflow-hidden {{ $slider->is_active ? '' : 'opacity-50' }}"><x-photo :path="$slider->image_path" alt="" :widths="[480]" sizes="20rem" draggable="false" :style="'object-position: '.$slider->focus_wide.'% 50%'" class="h-full w-full object-cover" /></div>
                                <div class="row-text min-w-0"><a href="{{ route('admin.sliders.edit', $slider) }}" draggable="false" class="font-semibold hover:text-accent hover:underline">{{ $slider->title }}</a></div>
                            </div>
                            <div class="row-status"><x-admin.status-toggle :action="route('admin.lists.status', ['sliders', $slider->id])" :label="$slider->title" :active="$slider->is_active" /></div>
                            <div class="row-actions flex items-center">
                                <a href="{{ route('admin.sliders.edit', $slider) }}" aria-label="Edit {{ $slider->title }}" title="Edit" class="icon-btn"><x-admin.icon name="edit" /></a>
                                <form action="{{ route('admin.sliders.destroy', $slider) }}" method="POST" data-confirm="“{{ $slider->title }}” will be removed from the homepage. To take it off for a while, hide it instead." data-confirm-title="Delete this slide?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" aria-label="Delete {{ $slider->title }}" title="Delete" class="icon-btn icon-btn-danger"><x-admin.icon name="trash" /></button>
                                </form>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>
            @if ($isSortable)
                <x-admin.order-bar :action="route('admin.lists.order', 'sliders')" />
            @endif
        </div>
    @endif
</x-admin.page-editor>
@endsection
