@extends('admin.layouts.app')

@section('title', 'Homepage slides')
@section('page-title', 'Homepage')

@section('content')
<x-admin.page-editor editor="home" current="slides">
    <div class="mb-5 flex flex-wrap items-start justify-between gap-3">
        <div>
            <h2 class="text-base font-semibold">Slides</h2>
            <p class="mt-1 text-muted">The slideshow at the top of the homepage, in the order it plays.</p>
        </div>
        <a href="{{ route('admin.sliders.create') }}" class="admin-btn admin-btn-primary min-h-10"><x-admin.icon name="plus" /> Add slide</a>
    </div>

    @if ($sliders->isEmpty())
        <p class="panel p-8 text-center text-muted">There are no slides, so the homepage shows the headline on a plain dark background.</p>
    @else
        @php($isSortable = $sliders->count() > 1)
        <div data-order-group>
            <ol @if ($isSortable) data-sortable data-first="1" @endif class="panel divide-y divide-line">
                @foreach ($sliders as $slider)
                    <li data-id="{{ $slider->id }}" data-label="{{ $slider->title }}" class="flex flex-wrap items-center gap-x-4 gap-y-3 p-3 sm:flex-nowrap sm:p-4">
                        @if ($isSortable)
                            <div class="flex shrink-0 items-center gap-1">
                                <x-admin.drag-handle :label="$slider->title" />
                                <span data-place class="w-5 text-muted tabular-nums">{{ $loop->iteration }}</span>
                            </div>
                        @endif
                        <x-photo :path="$slider->image_path" alt="" :widths="[480]" sizes="160px" :style="'object-position: '.$slider->focus_wide.'% 50%'" :class="'aspect-video w-28 shrink-0 rounded-md bg-canvas object-cover sm:w-40'.($slider->is_active ? '' : ' opacity-50')" />
                        <div class="min-w-0 flex-1">
                            <a href="{{ route('admin.sliders.edit', $slider) }}" class="font-semibold hover:text-accent hover:underline">{{ $slider->title }}</a>
                            <p class="mt-0.5 text-muted">{{ $slider->is_active ? 'Shown' : 'Hidden' }}</p>
                        </div>
                        <div class="flex gap-2 max-sm:w-full max-sm:pl-[3.25rem]">
                            <a href="{{ route('admin.sliders.edit', $slider) }}" class="admin-btn min-h-10">Edit</a>
                            <form action="{{ route('admin.sliders.destroy', $slider) }}" method="POST" data-confirm="“{{ $slider->title }}” will be removed from the homepage. To take it off for a while, edit it and hide it instead." data-confirm-title="Delete this slide?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" aria-label="Delete {{ $slider->title }}" class="admin-btn min-h-10 text-red-700">Delete</button>
                            </form>
                        </div>
                    </li>
                @endforeach
            </ol>
            @if ($isSortable)
                <x-admin.order-bar :action="route('admin.lists.order', 'sliders')" />
            @endif
        </div>
    @endif
</x-admin.page-editor>
@endsection
