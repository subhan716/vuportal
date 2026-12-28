@extends('admin.layouts.app')

@section('title', 'Events')
@section('page-title', 'Events')

@section('content')
    <x-admin.list-tools :list="$list" :action="route('admin.events.index')" label="Search events" :text="['other', 'events']">
        <a href="{{ route('admin.events.create') }}" class="admin-btn admin-btn-primary min-h-10"><x-admin.icon name="plus" /> Add event</a>
    </x-admin.list-tools>

    @if ($events->isEmpty())
        <x-admin.list-empty :list="$list">No events yet.</x-admin.list-empty>
    @else
        <x-admin.list-table :list="$list" :items="$events" name="events" heading="Event" :columns="['Date' => '8rem', 'Photos' => '4rem']">
            @foreach ($events as $event)
                @php($photos = $event->photos_count.' '.Str::plural('photo', $event->photos_count))
                <x-admin.list-row :item="$event" :index="$loop->index" :label="$event->title" :detail="$event->subtitle !== $event->title ? $event->subtitle : null" :summary="$photos" :cells="[$event->starts_on?->format('j M Y') ?? 'No date', $event->photos_count]"
                                  :view="route('campus.event', $event->slug)" first="first on the homepage and in the gallery" :confirm="'The event and its '.$photos.' will be deleted for good.'">
                    @if ($event->coverPath())
                        <x-photo :path="$event->coverPath()" alt="" :widths="[640]" sizes="64px" draggable="false" :style="$event->coverPosition()" class="h-full w-full object-cover" />
                    @endif
                </x-admin.list-row>
            @endforeach
        </x-admin.list-table>
    @endif
@endsection
