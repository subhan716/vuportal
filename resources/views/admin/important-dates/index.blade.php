@extends('admin.layouts.app')

@section('title', 'Important dates')
@section('page-title', 'Important dates')

@section('content')
    <div class="max-w-4xl space-y-8">
        @foreach ([
            ['Upcoming', 'Shown on the homepage and at the bottom of the other pages. The nearest one also gets the yellow bar on the homepage.', $upcoming, 'Add date', null, 'No upcoming dates. Every date on the website has passed.'],
            ['Passed', 'Still on the website, marked as passed. Hide or delete the ones you no longer need.', $passed, null, null, null],
            ['Useful links', 'Links without a date, shown beside the dates on every page except the homepage and Admissions.', $links, 'Add link', 'link', 'No links yet.'],
        ] as [$heading, $description, $items, $action, $type, $empty])
            @continue($items->isEmpty() && ! $empty)
            <section>
                <div class="mb-3 flex flex-wrap items-end justify-between gap-3">
                    <div class="max-w-xl">
                        <h2 class="text-base font-semibold">{{ $heading }}</h2>
                        <p class="mt-1 text-muted">{{ $description }}</p>
                    </div>
                    @if ($action)
                        <a href="{{ route('admin.important-dates.create', array_filter(['type' => $type])) }}" @class(['admin-btn min-h-10', 'admin-btn-primary' => ! $type])><x-admin.icon name="plus" /> {{ $action }}</a>
                    @endif
                </div>
                <ul class="panel divide-y divide-line">
                    @forelse ($items as $item)
                        <li class="flex flex-wrap items-center gap-x-5 gap-y-2 px-4 py-3 sm:flex-nowrap">
                            @if ($item->date_label)
                                <span class="w-24 shrink-0 font-medium tabular-nums {{ $heading === 'Passed' ? 'text-muted' : '' }}">{{ $item->calendarDate()?->format('j M Y') ?? $item->date_label }}</span>
                            @endif
                            <div class="min-w-0 flex-1 max-sm:basis-48">
                                <p class="font-medium wrap-anywhere">{{ $item->title }}</p>
                                @if ($item->url)
                                    <p class="truncate text-muted">{{ $item->url }}</p>
                                @endif
                                @if (! $item->is_active || $next?->is($item))
                                    <p class="{{ $item->is_active ? 'text-accent' : 'text-muted' }}">{{ $item->is_active ? 'Next on the homepage' : 'Hidden' }}</p>
                                @endif
                            </div>
                            <div class="flex gap-2 max-sm:w-full">
                                <a href="{{ route('admin.important-dates.edit', $item) }}" aria-label="Edit {{ $item->title }}" class="admin-btn min-h-10">Edit</a>
                                <form action="{{ route('admin.important-dates.destroy', $item) }}" method="POST" data-confirm="“{{ $item->title }}” will be removed from the website." data-confirm-title="Delete this {{ $item->date_label ? 'date' : 'link' }}?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" aria-label="Delete {{ $item->title }}" class="admin-btn min-h-10 text-red-700">Delete</button>
                                </form>
                            </div>
                        </li>
                    @empty
                        <li class="px-4 py-6 text-center text-muted">{{ $empty }}</li>
                    @endforelse
                </ul>
            </section>
        @endforeach
    </div>
@endsection
