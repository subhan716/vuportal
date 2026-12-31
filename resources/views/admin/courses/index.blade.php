@extends('admin.layouts.app')

@section('title', 'Courses')
@section('page-title', 'Courses')

@section('content')
    <x-admin.banner title="Courses" icon="book" tone="navy" class="mb-5">
        <p class="max-w-xl">Professional courses that have their own page. The short courses are under <a href="{{ route('admin.pages.edit', ['admissions', 'short_courses']) }}" class="font-medium text-white underline">Admissions</a>.</p>
        <x-slot:actions>
            <a href="{{ route('admin.pages.edit', ['home', 'courses']) }}" class="banner-btn banner-btn-quiet"><x-admin.icon name="edit" class="h-4 w-4" /> Edit headings</a>
            <a href="{{ route('admin.courses.create') }}" class="banner-btn"><x-admin.icon name="plus" class="h-4 w-4" /> Add course</a>
        </x-slot:actions>
    </x-admin.banner>
    <x-admin.list-tools :list="$list" :selectable="$courses->isNotEmpty()" cards :action="route('admin.courses.index')" label="Search courses" />

    @if ($courses->isEmpty())
        <x-admin.list-empty :list="$list">There are no courses yet.</x-admin.list-empty>
    @else
        <x-admin.list-table :list="$list" cards="compact" :items="$courses" name="courses" heading="Course" :columns="['Duration' => '7rem', 'Outline' => '7rem']">
            @foreach ($courses as $course)
                @php($outline = $course->modules_count ? $course->modules_count.' '.Str::plural('section', $course->modules_count) : 'None')
                <x-admin.list-row :item="$course" :index="$loop->index" icon="book" color="#cfe1f7" :label="$course->title" :summary="collect([$course->duration, $course->modules_count ? $outline : 'No outline yet'])->filter()->join(', ')" :cells="[$course->duration, $outline]"
                                  :view="route('programs.show', $course->slug)" first="the first course on the website" confirm="The course and its outline will be deleted for good.">
                    @if ($course->image_path)
                        <x-photo :path="$course->image_path" alt="" :widths="[480]" sizes="6rem" draggable="false" class="h-full w-full object-cover" />
                    @endif
                </x-admin.list-row>
            @endforeach
        </x-admin.list-table>
    @endif
@endsection
