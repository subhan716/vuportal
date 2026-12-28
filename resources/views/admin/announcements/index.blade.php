@extends('admin.layouts.app')

@section('title', 'Announcements')
@section('page-title', 'Announcements')

@section('content')
    <p class="mb-5 max-w-3xl text-muted">Any big news: admissions, an event, results, a holiday or an urgent notice. An announcement appears on the homepage on its first day and goes away by itself after its last day. If several popups are live, only the highest one in this list opens.</p>

    <x-admin.list-tools :list="$list" :action="route('admin.announcements.index')" label="Search announcements">
        <a href="{{ route('admin.announcements.create') }}" class="admin-btn admin-btn-primary min-h-10"><x-admin.icon name="plus" /> Add announcement</a>
    </x-admin.list-tools>

    @if ($announcements->isEmpty())
        <x-admin.list-empty :list="$list">No announcements yet.</x-admin.list-empty>
    @else
        <x-admin.list-table :list="$list" :items="$announcements" name="announcements" heading="Announcement" :columns="['Kind' => '9rem', 'Shown as' => '7rem', 'Now' => '11rem']">
            @foreach ($announcements as $announcement)
                @php($place = $announcement->in_popup ? ($announcement->in_bar ? 'Popup and bar' : 'Popup') : 'Bar')
                <x-admin.list-row :item="$announcement" :index="$loop->index" :label="$announcement->title" :detail="$announcement->id === $popupId ? 'This popup opens now' : null"
                                  :summary="$announcement->look()['label'].' · '.$place.' · '.$announcement->stateLabel()" :cells="[$announcement->look()['label'], $place, $announcement->stateLabel()]"
                                  first="first, so its popup opens before the others" confirm="The announcement and its poster will be deleted for good.">
                    @if ($announcement->image_path)
                        <x-photo :path="$announcement->image_path" alt="" :widths="[640]" sizes="64px" draggable="false" class="h-full w-full object-cover" />
                    @endif
                </x-admin.list-row>
            @endforeach
        </x-admin.list-table>
    @endif
@endsection
