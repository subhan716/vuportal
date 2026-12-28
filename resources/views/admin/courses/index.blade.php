@extends('admin.layouts.app')

@section('title', 'Courses')
@section('page-title', 'Courses')

@section('content')
    <x-admin.list-tools :list="$list" :action="route('admin.courses.index')" label="Search courses" :text="['home', 'courses']">
        <a href="{{ route('admin.courses.create') }}" class="admin-btn admin-btn-primary min-h-10"><x-admin.icon name="plus" /> Add course</a>
    </x-admin.list-tools>
    <p class="mb-5 max-w-[80ch] text-muted">Professional courses that have their own page, in the order the website shows them. The short courses are under <a href="{{ route('admin.pages.edit', ['admissions', 'short_courses']) }}" class="font-medium text-accent hover:underline">Admissions</a>.</p>
    @if ($courses->isEmpty())
        <x-admin.list-empty :list="$list">There are no courses yet.</x-admin.list-empty>
    @else
        <x-admin.list-table :list="$list" :items="$courses" name="courses" heading="Course" :columns="['Duration' => '7rem', 'Outline' => '7rem']">
            @foreach ($courses as $course)
                @php($outline = $course->modules_count ? $course->modules_count.' '.Str::plural('section', $course->modules_count) : 'None')
                <x-admin.list-row :item="$course" :index="$loop->index" :label="$course->title" :summary="collect([$course->duration, 'outline: '.Str::lower($outline)])->filter()->join(', ')" :cells="[$course->duration, $outline]"
                                  :view="route('programs.show', $course->slug)" first="the first course on the website" confirm="The course and its outline will be deleted for good.">
                    @if ($course->image_path)
                        <x-photo :path="$course->image_path" alt="" :widths="[480]" sizes="64px" draggable="false" class="h-full w-full object-cover" />
                    @endif
                </x-admin.list-row>
            @endforeach
        </x-admin.list-table>
    @endif
@endsection
