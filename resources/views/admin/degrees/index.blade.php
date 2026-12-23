@extends('admin.layouts.app')

@section('title', 'Degree programs')
@section('page-title', 'Degree programs')

@section('content')
    <div class="grid items-start gap-6 xl:grid-cols-2">
        @foreach ([
            ['Faculties', 'Shown with photos on the homepage. Their posters are on the Admissions page.', $faculties, 'faculty', 'degree-faculties'],
            ['Programs by level', 'The full list of programs on the homepage, the Admissions page and in search.', $levels, 'level', 'degree-levels'],
        ] as [$heading, $description, $items, $noun, $route])
            <section class="panel">
                <div class="flex items-start justify-between gap-4 border-b border-line px-5 py-4">
                    <div>
                        <h2 class="text-base font-semibold">{{ $heading }}</h2>
                        <p class="mt-1 text-muted">{{ $description }}</p>
                    </div>
                    <a href="{{ route("admin.{$route}.create") }}" class="admin-btn min-h-10 shrink-0"><x-admin.icon name="plus" /> Add {{ $noun }}</a>
                </div>
                @if ($items->isEmpty())
                    <p class="p-5 text-muted">Nothing here yet.</p>
                @endif
                <ol class="divide-y divide-line">
                    @foreach ($items as $item)
                        <li class="flex flex-wrap items-center gap-x-4 gap-y-2 p-3 sm:flex-nowrap sm:px-4">
                            <x-admin.move-buttons :action="route('admin.'.$route.'.move', $item)" :label="$item->name" :first="$loop->first" :last="$loop->last" />
                            <div class="min-w-0 flex-1">
                                <a href="{{ route("admin.{$route}.edit", $item) }}" class="font-semibold hover:text-accent hover:underline">{{ $item->name }}</a>
                                <p class="mt-0.5 line-clamp-2 text-muted">{{ $item->is_active ? '' : 'Hidden. ' }}{{ $noun === 'faculty' ? implode(', ', $item->subjects) : count($item->programs).' '.Str::plural('program', count($item->programs)) }}</p>
                            </div>
                            <x-admin.row-actions :edit="route('admin.'.$route.'.edit', $item)" :destroy="route('admin.'.$route.'.destroy', $item)" :label="$item->name" :title="'Delete this '.$noun.'?'"
                                                 :confirm="'“'.$item->name.'” will be deleted for good. To take it off the website for a while, edit it and hide it instead.'" />
                        </li>
                    @endforeach
                </ol>
            </section>
        @endforeach
    </div>
@endsection
