@extends('admin.layouts.app')

@section('title', 'Important dates')
@section('page-title', 'Important dates')

@section('content')
    <x-admin.banner title="Important dates" icon="calendar" tone="navy">
        <span class="banner-pill">{{ $upcoming->count() }} upcoming</span>
        <span class="banner-pill">{{ $passed->count() }} passed</span>
        <span class="banner-pill">{{ $links->count() }} {{ Str::plural('link', $links->count()) }}</span>
        <x-slot:actions>
            <a href="{{ route('admin.important-dates.create', ['type' => 'link']) }}" class="banner-btn banner-btn-quiet"><x-admin.icon name="plus" class="h-4 w-4" /> Add link</a>
            <a href="{{ route('admin.important-dates.create') }}" class="banner-btn"><x-admin.icon name="plus" class="h-4 w-4" /> Add date</a>
        </x-slot:actions>
    </x-admin.banner>

    <div class="mt-5 grid items-start gap-5 xl:grid-cols-[minmax(0,1fr)_24rem]">
        <div class="min-w-0 space-y-5">
            @if ($next)
                <section aria-label="Next date" class="next-date">
                    <x-admin.date-leaf :date="$next->calendarDate()" class="date-leaf-large" />
                    <div class="min-w-0 flex-1 basis-52">
                        <p class="text-2xl font-bold tracking-tight text-amber-900">{{ $next->countdown() }}</p>
                        <p class="mt-0.5 text-lg leading-snug font-semibold wrap-anywhere">{{ $next->title }}</p>
                        <p class="mt-1 text-amber-950/80">Next on the homepage, in the yellow bar</p>
                    </div>
                    @include('admin.important-dates.actions', ['item' => $next])
                </section>
            @endif

            @php($later = $upcoming->reject(fn ($item) => $next?->is($item)))
            @if ($later->isNotEmpty() || ! $next)
                <x-admin.card :title="$next ? 'Later' : 'Upcoming'" icon="calendar" tone="blue" description="Shown on the homepage and at the bottom of the other pages.">
                    @if ($upcoming->isEmpty())
                        <div class="rounded-xl bg-amber-50 px-4 py-8 text-center">
                            <p class="font-semibold">No upcoming dates</p>
                            <p class="text-muted">Every date on the website has passed.</p>
                            <a href="{{ route('admin.important-dates.create') }}" class="admin-btn admin-btn-primary mt-4 min-h-10"><x-admin.icon name="plus" /> Add the next date</a>
                        </div>
                    @else
                        <ul class="space-y-3">
                            @foreach ($later as $item)
                                @include('admin.important-dates.date', ['compact' => false])
                            @endforeach
                        </ul>
                    @endif
                </x-admin.card>
            @endif

            @if ($passed->isNotEmpty())
                <x-admin.card title="Passed" icon="history" tone="gray" description="Still on the website, marked as passed. Hide or delete the ones you no longer need.">
                    <ul class="space-y-3">
                        @foreach ($passed->reverse() as $item)
                            @include('admin.important-dates.date', ['compact' => true])
                        @endforeach
                    </ul>
                </x-admin.card>
            @endif
        </div>

        <x-admin.card title="Useful links" icon="external" tone="teal" description="Beside the dates on every page except the homepage and Admissions.">
            <ul class="-my-2 divide-y divide-line">
                @forelse ($links as $item)
                    <li class="flex items-center gap-2 py-2.5">
                        <div class="min-w-0 flex-1">
                            <p class="font-medium wrap-anywhere">{{ $item->title }}</p>
                            <p class="truncate text-xs text-muted">{{ $item->url }}</p>
                            @unless ($item->is_active)
                                <span class="mt-1 inline-block rounded-full bg-amber-100 px-2 text-xs leading-5 font-medium text-amber-900">Hidden</span>
                            @endunless
                        </div>
                        @include('admin.important-dates.actions')
                    </li>
                @empty
                    <li class="py-2.5 text-muted">No links yet.</li>
                @endforelse
            </ul>
        </x-admin.card>
    </div>
@endsection
