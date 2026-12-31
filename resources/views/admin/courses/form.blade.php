@extends('admin.layouts.app')

@section('title', $course->exists ? 'Edit '.$course->title : 'Add course')
@section('page-title', $course->exists ? 'Edit course' : 'Add course')

@php($openModule = $course->exists ? request()->query('section') : null)

@section('content')
    <a href="{{ \App\Services\AdminList::url('courses') }}" class="-mt-2 mb-2 inline-flex min-h-11 items-center gap-1.5 font-medium text-accent"><x-admin.icon name="chevron" class="h-4 w-4 rotate-90" /> All courses</a>

    <x-admin.banner :title="$course->title ?? 'New course'" icon="book" tone="navy" :photo="$course->image_path" preview="title">
        @if ($course->exists)
            <span class="banner-pill"><span aria-hidden="true" class="h-2 w-2 rounded-full {{ $course->is_active ? 'bg-emerald-400' : 'bg-amber-400' }}"></span> {{ $course->is_active ? 'Shown on the website' : 'Hidden' }}</span>
            @if ($course->duration)
                <span class="banner-pill">{{ $course->duration }}</span>
            @endif
            <span class="banner-pill">{{ $course->modules->count() }} outline {{ Str::plural('section', $course->modules->count()) }}</span>
        @else
            Save the details first, then add the outline.
        @endif
        @if ($course->exists && $course->is_active)
            <x-slot:actions>
                <a href="{{ route('programs.show', $course->slug) }}" target="_blank" class="banner-btn">Open this page <x-admin.icon name="external" class="h-4 w-4" /></a>
            </x-slot:actions>
        @endif
    </x-admin.banner>

    <div class="mt-5 grid items-start gap-5 xl:grid-cols-2">
        <form action="{{ $course->exists ? route('admin.courses.update', $course) : route('admin.courses.store') }}" method="POST" enctype="multipart/form-data" data-warn-unsaved data-live-preview class="min-w-0">
            @csrf
            @if ($course->exists)
                @method('PUT')
            @endif
            <x-admin.card title="Details" icon="edit" tone="blue">
                <div class="space-y-4">
                    <div class="grid gap-4 sm:grid-cols-[minmax(0,1fr)_9rem]">
                        <x-admin.field label="Title" name="title" :value="$course->title" required maxlength="150" />
                        <x-admin.field label="Duration" name="duration" :value="$course->duration" maxlength="80" placeholder="2 months" />
                    </div>
                    <x-admin.field label="About the course" name="overview" type="textarea" :value="$course->overview" rows="4" maxlength="5000" class="max-h-60 min-h-28" />
                    <div data-photo data-photo-limit="5" class="flex flex-wrap items-center gap-4">
                        <img data-photo-preview src="{{ $course->image_path ? asset($course->image_path) : '' }}" alt="Course photo" @if (! $course->image_path) hidden @endif class="aspect-[3/2] w-32 rounded-xl bg-canvas object-cover">
                        <x-admin.photo-field name="image" :label="$course->image_path ? 'Change photo' : 'Choose photo'" />
                    </div>
                    <div class="rounded-xl bg-canvas px-4 py-3">
                        <x-admin.switch name="is_active" label="Show on the website" on="Visitors can see this course." off="Only admins can see this course." :checked="(bool) ($errors->any() ? old('is_active') : $course->is_active)" />
                    </div>
                    <div class="flex justify-end gap-2">
                        <a href="{{ \App\Services\AdminList::url('courses') }}" class="admin-btn min-h-10">Cancel</a>
                        <button type="submit" class="admin-btn admin-btn-primary min-h-10">{{ $course->exists ? 'Save details' : 'Continue to outline' }}</button>
                    </div>
                </div>
            </x-admin.card>
        </form>

        @if ($course->exists)
            {{-- Sections stay in place while one of them is open for editing. --}}
            @php($isSortable = $openModule === null && $course->modules->count() > 1)
            <div data-order-group class="min-w-0">
                <x-admin.card id="outline" title="Outline" icon="file" tone="teal" description="What students learn, section by section." class="scroll-mt-20">
                    @if ($openModule !== 'new')
                        <x-slot:actions>
                            <a href="{{ route('admin.courses.edit', [$course, 'section' => 'new']) }}#outline" class="admin-btn min-h-10"><x-admin.icon name="plus" class="h-4 w-4" /> Add section</a>
                        </x-slot:actions>
                    @endif
                    @if (session('outline_saved'))
                        <p role="status" class="mb-3 rounded-xl bg-green-50 px-4 py-2.5 text-green-800">{{ session('outline_saved') }}</p>
                    @endif
                    @if ($openModule === 'new')
                        @include('admin.courses.module', ['module' => null])
                    @endif
                    @if ($course->modules->isEmpty() && $openModule !== 'new')
                        <p class="rounded-xl bg-canvas p-4 text-muted">No outline yet, so the course page shows only the details.</p>
                    @endif
                    <ol @if ($isSortable) data-sortable data-first="1" @endif class="-mx-3 -mb-2">
                        @foreach ($course->modules as $module)
                            <li data-id="{{ $module->id }}" data-label="{{ $module->title }}" class="rounded-xl">
                                @if ($openModule === (string) $module->id)
                                    <div class="px-3 py-1">@include('admin.courses.module')</div>
                                @else
                                    @php($edit = route('admin.courses.edit', [$course, 'section' => $module->id]).'#outline')
                                    <div class="flex items-center gap-3 rounded-xl py-1.5 pr-1 pl-2 hover:bg-canvas">
                                        @if ($isSortable)
                                            <x-admin.drag-handle :label="$module->title" />
                                        @endif
                                        <span data-place class="tone-navy tone-chip grid h-10 w-10 shrink-0 place-items-center rounded-lg font-bold tabular-nums max-sm:hidden">{{ $loop->iteration }}</span>
                                        <div class="min-w-0 flex-1">
                                            <a href="{{ $edit }}" draggable="false" class="block font-semibold hover:text-accent hover:underline sm:truncate">{{ $module->title }}</a>
                                            <p class="truncate text-xs text-muted">{{ count($module->topics ?? []) }} {{ Str::plural('topic', count($module->topics ?? [])) }}: {{ implode(', ', $module->topics ?? []) }}</p>
                                        </div>
                                        <div class="flex shrink-0 items-center">
                                            <a href="{{ $edit }}" aria-label="Edit {{ $module->title }}" title="Edit" class="icon-btn max-sm:hidden"><x-admin.icon name="edit" /></a>
                                            <form action="{{ route('admin.courses.modules.destroy', $module) }}" method="POST" data-confirm="“{{ $module->title }}” and its topics will be deleted from the outline." data-confirm-title="Delete this section?">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" aria-label="Delete {{ $module->title }}" title="Delete" class="icon-btn icon-btn-danger"><x-admin.icon name="trash" /></button>
                                            </form>
                                        </div>
                                    </div>
                                @endif
                            </li>
                        @endforeach
                    </ol>
                </x-admin.card>
                @if ($isSortable)
                    <x-admin.order-bar :action="route('admin.courses.modules.order', $course)" />
                @endif
            </div>
        @endif
    </div>
@endsection
