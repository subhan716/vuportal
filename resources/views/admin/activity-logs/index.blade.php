@extends('admin.layouts.app')

@section('title', 'Activity log')
@section('page-title', 'Activity log')

@php($today = now(config('app.display_timezone')))
@php($marks = ['added' => ['plus', 'bg-emerald-100 text-emerald-900'], 'changed' => ['edit', 'bg-accent-soft text-accent'], 'deleted' => ['close', 'bg-red-100 text-red-800'], 'account' => ['shield', 'bg-canvas text-muted']])

@section('content')
    <x-admin.list-tools :list="$list" :action="route('admin.activity-logs.index')" label="Search activity" />

    @forelse ($days as $date => $entries)
        @php($day = $entries->first()->localTime())
        <section aria-labelledby="day-{{ $date }}" class="mb-6">
            <h2 id="day-{{ $date }}" class="mb-2 font-semibold">{{ match (true) { $day->isSameDay($today) => 'Today', $day->isSameDay($today->copy()->subDay()) => 'Yesterday', default => $day->format('l, j F Y') } }}</h2>
            <ol class="panel divide-y divide-line">
                @foreach ($entries as $log)
                    @php([$icon, $color] = $marks[$log->kind()])
                    <li class="flex items-start gap-3 px-4 py-2.5 md:items-center">
                        <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full {{ $color }}"><x-admin.icon :name="$icon" class="h-4 w-4" /></span>
                        <div class="min-w-0 flex-1 md:grid md:grid-cols-[minmax(0,1fr)_12rem_8.5rem] md:items-center md:gap-x-4">
                            <p class="wrap-anywhere">{{ $log->description ?? Str::ucfirst(str_replace('_', ' ', $log->action)) }}</p>
                            <p class="truncate text-muted">{{ $log->user?->name ?? 'System or deleted admin' }}</p>
                            <p class="truncate text-muted max-md:hidden" title="Internet address {{ $log->ip_address }}">{{ $log->ip_address }}</p>
                        </div>
                        <time datetime="{{ $log->created_at->toIso8601String() }}" class="w-16 shrink-0 text-right whitespace-nowrap text-muted tabular-nums">{{ $log->localTime()->format('g:i A') }}</time>
                    </li>
                @endforeach
            </ol>
        </section>
    @empty
        <x-admin.list-empty :list="$list">No activity yet.</x-admin.list-empty>
    @endforelse
    {{ $logs->links('vendor.pagination.admin') }}
@endsection
