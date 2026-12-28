@extends('admin.layouts.app')

@section('title', $course->exists ? 'Edit '.$course->title : 'Add course')
@section('page-title', $course->exists ? 'Edit course' : 'Add course')

@php($openModule = $course->exists ? request()->query('section') : null)

@section('content')
    <a href="{{ \App\Services\AdminList::url('courses') }}" class="-mt-2 mb-2 inline-flex min-h-11 items-center gap-1.5 font-medium text-accent"><x-admin.icon name="chevron" class="h-4 w-4 rotate-90" /> All courses</a>

    <div class="grid items-start gap-6 xl:grid-cols-2">
        <form action="{{ $course->exists ? route('admin.courses.update', $course) : route('admin.courses.store') }}" method="POST" enctype="multipart/form-data" data-warn-unsaved class="panel">
            @csrf
            @if ($course->exists)
                @method('PUT')
            @endif
            <div class="flex items-center justify-between gap-4 border-b border-line px-5 py-3">
                <h2 class="flex min-h-10 items-center text-base font-semibold">Details</h2>
                @if ($course->exists && $course->is_active)
                    <a href="{{ route('programs.show', $course->slug) }}" target="_blank" class="admin-btn min-h-10">Open this page <x-admin.icon name="external" class="h-4 w-4" /></a>
                @endif
            </div>
            <div class="space-y-5 p-5">
                <x-admin.field label="Title" name="title" :value="$course->title" required maxlength="150" />
                <x-admin.field label="Duration" name="duration" :value="$course->duration" maxlength="80" hint="For example 2 months." />
                <x-admin.field label="About the course" name="overview" type="textarea" :value="$course->overview" rows="4" maxlength="5000" class="max-h-96" />
                <div data-photo data-photo-limit="5" class="flex flex-wrap items-start gap-4">
                    <img data-photo-preview src="{{ $course->image_path ? asset($course->image_path) : '' }}" alt="Course photo" @if (! $course->image_path) hidden @endif class="aspect-[3/2] w-40 rounded-md bg-canvas object-cover">
                    <x-admin.photo-field name="image" :label="$course->image_path ? 'Change photo' : 'Choose photo'" />
                </div>
                <label class="flex min-h-10 items-center gap-2.5 font-medium">
                    <input type="checkbox" name="is_active" value="1" @checked($errors->any() ? old('is_active') : $course->is_active) class="h-4 w-4 accent-accent"> Show on the website
                </label>
            </div>
            <div class="flex justify-end gap-2 border-t border-line px-5 py-3">
                <a href="{{ \App\Services\AdminList::url('courses') }}" class="admin-btn min-h-10">Cancel</a>
                <button type="submit" class="admin-btn admin-btn-primary min-h-10">{{ $course->exists ? 'Save details' : 'Continue to outline' }}</button>
            </div>
        </form>

        @if ($course->exists)
            {{-- Sections stay in place while one of them is open for editing. --}}
            @php($isSortable = $openModule === null && $course->modules->count() > 1)
            <div data-order-group>
                <section id="outline" class="panel scroll-mt-20">
                    <div class="flex items-center justify-between gap-4 border-b border-line px-5 py-3">
                        <h2 class="text-base font-semibold">Outline</h2>
                        @if ($openModule !== 'new')
                            <a href="{{ route('admin.courses.edit', [$course, 'section' => 'new']) }}#outline" class="admin-btn min-h-10"><x-admin.icon name="plus" /> Add section</a>
                        @endif
                    </div>
                    @if (session('outline_saved'))
                        <p role="status" class="border-b border-line bg-green-50 px-5 py-3 text-green-800">{{ session('outline_saved') }}</p>
                    @endif
                    @if ($openModule === 'new')
                        @include('admin.courses.module', ['module' => null])
                    @endif
                    @if ($course->modules->isEmpty() && $openModule !== 'new')
                        <p class="p-5 text-muted">No outline yet, so the course page shows only the details.</p>
                    @endif
                    <ol @if ($isSortable) data-sortable data-first="1" @endif class="divide-y divide-line">
                        @foreach ($course->modules as $module)
                            <li data-id="{{ $module->id }}" data-label="{{ $module->title }}">
                                @if ($openModule === (string) $module->id)
                                    @include('admin.courses.module')
                                @else
                                    <div class="flex flex-wrap items-center gap-x-4 gap-y-2 p-3 sm:flex-nowrap sm:px-4">
                                        @if ($isSortable)
                                            <div class="flex shrink-0 items-center gap-1">
                                                <x-admin.drag-handle :label="$module->title" />
                                                <span data-place class="w-5 text-muted tabular-nums">{{ $loop->iteration }}</span>
                                            </div>
                                        @endif
                                        <div class="min-w-0 flex-1">
                                            <p class="font-semibold">{{ $module->title }}</p>
                                            <p class="mt-0.5 line-clamp-2 text-muted">{{ implode(', ', $module->topics ?? []) }}</p>
                                        </div>
                                        <x-admin.row-actions :edit="route('admin.courses.edit', [$course, 'section' => $module->id]).'#outline'" :destroy="route('admin.courses.modules.destroy', $module)" :label="$module->title" title="Delete this section?"
                                                             :confirm="'“'.$module->title.'” and its topics will be deleted from the outline.'" />
                                    </div>
                                @endif
                            </li>
                        @endforeach
                    </ol>
                </section>
                @if ($isSortable)
                    <x-admin.order-bar :action="route('admin.courses.modules.order', $course)" />
                @endif
            </div>
        @endif
    </div>
@endsection
