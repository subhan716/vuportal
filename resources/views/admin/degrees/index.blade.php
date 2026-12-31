@extends('admin.layouts.app')

@section('title', 'Degree programs')
@section('page-title', 'Degree programs')

@section('content')
    <x-admin.banner title="Degree programs" icon="graduation" tone="navy">
        <span class="banner-pill">{{ $faculties->count() }} {{ Str::plural('faculty', $faculties->count()) }}</span>
        <span class="banner-pill">{{ $levels->count() }} {{ Str::plural('level', $levels->count()) }}</span>
        <span class="banner-pill">{{ $levels->sum(fn ($level) => count($level->programs)) }} programs</span>
        <x-slot:actions>
            <a href="{{ route('admin.degree-levels.create') }}" class="banner-btn banner-btn-quiet"><x-admin.icon name="plus" class="h-4 w-4" /> Add level</a>
            <a href="{{ route('admin.degree-faculties.create') }}" class="banner-btn"><x-admin.icon name="plus" class="h-4 w-4" /> Add faculty</a>
        </x-slot:actions>
    </x-admin.banner>

    <div class="mt-5 grid items-start gap-5 xl:grid-cols-2">
        @foreach ([['Faculties', 'image', 'teal', 'With photos on the homepage. Posters are on Admissions.', $faculties, 'degree-faculties', 'faculty'], ['Programs by level', 'book', 'blue', 'The full list on the homepage, Admissions and in search.', $levels, 'degree-levels', 'level']] as [$heading, $icon, $tone, $description, $items, $route, $noun])
            <div data-order-group class="min-w-0">
                <x-admin.card :title="$heading" :icon="$icon" :tone="$tone" :description="$description">
                    @if ($items->isEmpty())
                        <p class="text-muted">Nothing here yet.</p>
                    @endif
                    @if ($noun === 'level' && $items->isNotEmpty())
                        <div aria-hidden="true" class="flex gap-3 border-b border-line pb-2 text-xs font-medium text-muted max-sm:hidden">
                            <span class="flex-1 {{ $items->count() > 1 ? 'pl-12' : '' }}">Level</span>
                            <span class="w-16 text-right">Programs</span>
                            <span class="w-40">Status</span>
                        </div>
                    @endif
                    <ol @if ($items->count() > 1) data-sortable data-first="1" @endif class="{{ $noun === 'level' ? '-mb-3 divide-y divide-line' : '-mx-3 -my-2' }}">
                        @foreach ($items as $item)
                            <li data-id="{{ $item->id }}" data-label="{{ $item->name }}" class="flex items-center gap-3 hover:bg-canvas {{ $noun === 'level' ? 'py-1' : 'rounded-xl py-1.5 pr-1 pl-2' }}">
                                @if ($items->count() > 1)
                                    <x-admin.drag-handle :label="$item->name" />
                                    <span data-place class="sr-only">{{ $loop->iteration }}</span>
                                @endif
                                @if ($noun === 'faculty')
                                    <x-photo :path="$item->photo_path" alt="" :widths="[320]" sizes="4rem" draggable="false" :style="'object-position: '.$item->photo_focus.'% 50%'" class="h-11 w-16 shrink-0 rounded-lg object-cover max-sm:hidden {{ $item->is_active ? '' : 'opacity-50' }}" />
                                @endif
                                <div class="min-w-0 flex-1">
                                    <a href="{{ route("admin.{$route}.edit", $item) }}" draggable="false" title="{{ $item->name }}" class="block font-semibold hover:text-accent sm:truncate hover:underline">{{ $item->name }}</a>
                                    @if ($noun === 'faculty')
                                        <p class="truncate text-xs text-muted">{{ implode(', ', $item->subjects) }}</p>
                                    @else
                                        <p class="text-xs text-muted sm:hidden">{{ count($item->programs) }} {{ Str::plural('program', count($item->programs)) }}</p>
                                    @endif
                                </div>
                                @if ($noun === 'level')
                                    <span class="w-16 shrink-0 text-right tabular-nums max-sm:hidden">{{ count($item->programs) }}</span>
                                @endif
                                <div class="shrink-0"><x-admin.status-toggle :action="route('admin.lists.status', [$route, $item->id])" :label="$item->name" :active="$item->is_active" /></div>
                                <div class="-ml-2 flex shrink-0 items-center">@include('admin.degrees.actions')</div>
                            </li>
                        @endforeach
                    </ol>
                </x-admin.card>
                @if ($items->count() > 1)
                    <x-admin.order-bar :action="route('admin.lists.order', $route)" />
                @endif
            </div>
        @endforeach
    </div>
@endsection
