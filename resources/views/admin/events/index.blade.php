@extends('admin.layouts.app')

@section('title', 'Events')
@section('page-title', 'Events')

@section('content')
    <x-admin.banner title="Campus events" icon="camera" tone="navy" class="mb-5">
        <span class="banner-pill">{{ $counts['shown'] }} on the website</span>
        @if ($counts['hidden'])
            <a href="{{ route('admin.events.index', ['status' => 'hidden']) }}" class="banner-pill hover:bg-white/30">{{ $counts['hidden'] }} hidden</a>
        @endif
        <span class="banner-pill">{{ number_format($counts['photos']) }} {{ Str::plural('photo', $counts['photos']) }}</span>
        <x-slot:actions>
            <a href="{{ route('admin.pages.edit', ['other', 'events']) }}" class="banner-btn banner-btn-quiet"><x-admin.icon name="edit" class="h-4 w-4" /> Edit headings</a>
            <a href="{{ route('admin.events.create') }}" class="banner-btn"><x-admin.icon name="plus" class="h-4 w-4" /> Add event</a>
        </x-slot:actions>
    </x-admin.banner>
    <x-admin.list-tools :list="$list" :selectable="$events->isNotEmpty()" cards :action="route('admin.events.index')" label="Search events" />

    @if ($events->isEmpty())
        <x-admin.list-empty :list="$list">No events yet.</x-admin.list-empty>
    @else
        <x-admin.list-table :list="$list" cards="wide" :items="$events" name="events" heading="Event" :columns="['Date' => '8rem', 'Photos' => '4rem']">
            @foreach ($events as $event)
                @php($photos = $event->photos_count.' '.Str::plural('photo', $event->photos_count))
                <x-admin.list-row :item="$event" :index="$loop->index" :label="$event->title" :detail="$event->subtitle !== $event->title ? $event->subtitle : null" :summary="$photos" :cells="[$event->starts_on?->format('j M Y') ?? 'No date', $event->photos_count]"
                                  :view="route('campus.event', $event->slug)" first="first on the homepage and in the gallery" :confirm="'The event and its '.$photos.' will be deleted for good.'">
                    @if ($event->coverPath())
                        <x-photo :path="$event->coverPath()" alt="" :widths="[640]" sizes="18rem" draggable="false" :style="$event->coverPosition()" class="h-full w-full object-cover" />
                    @endif
                </x-admin.list-row>
            @endforeach
        </x-admin.list-table>
    @endif
@endsection
