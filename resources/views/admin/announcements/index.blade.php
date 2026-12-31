@extends('admin.layouts.app')

@section('title', 'Announcements')
@section('page-title', 'Announcements')

@section('content')
    <x-admin.banner title="Announcements" icon="megaphone" tone="navy">
        <p class="max-w-xl">Big news for the homepage: admissions, results, a holiday or an urgent notice. Each one appears on its first day and goes away after its last day.</p>
        <x-slot:actions>
            <a href="{{ route('admin.announcements.create') }}" class="banner-btn"><x-admin.icon name="plus" class="h-4 w-4" /> Add announcement</a>
        </x-slot:actions>
    </x-admin.banner>

    <section aria-label="On the homepage now" class="my-5 grid gap-5 md:grid-cols-2">
        @foreach ([['Popup on the homepage now', $popup, 'No popup opens today.'], ['Bar on the homepage now', $bar, 'No bar is shown today.']] as [$heading, $current, $empty])
            <div class="dash-card flex items-center gap-4 p-5">
                <span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl text-[#0a192f]" style="background: {{ $current?->look()['accent'] ?? '#e3e6eb' }}"><x-admin.icon :name="$current?->look()['icon'] ?? 'megaphone'" /></span>
                <div class="min-w-0">
                    <h2 class="flex items-center gap-2 text-xs font-medium text-muted"><span aria-hidden="true" class="h-2 w-2 rounded-full {{ $current ? 'bg-emerald-600' : 'bg-slate-400' }}"></span> {{ $heading }}</h2>
                    <p class="truncate text-base {{ $current ? 'font-semibold' : 'text-muted' }}">{{ $current?->title ?? $empty }}</p>
                    @if ($current)
                        <p class="text-muted">{{ $current->exists ? $current->stateLabel() : 'From the event of the same name' }}</p>
                    @endif
                </div>
            </div>
        @endforeach
    </section>

    <x-admin.list-tools :list="$list" :selectable="$announcements->isNotEmpty()" cards :action="route('admin.announcements.index')" label="Search announcements" />

    @if ($announcements->isEmpty())
        <x-admin.list-empty :list="$list">No announcements yet.</x-admin.list-empty>
    @else
        <x-admin.list-table :list="$list" cards="wide" :items="$announcements" name="announcements" heading="Announcement" :columns="['Kind' => '9rem', 'Shown as' => '7rem', 'Now' => '11rem']">
            @foreach ($announcements as $announcement)
                @php($place = $announcement->in_popup ? ($announcement->in_bar ? 'Popup and bar' : 'Popup') : 'Bar')
                <x-admin.list-row :item="$announcement" :index="$loop->index" :label="$announcement->title" :detail="$announcement->id === $popup?->id ? 'This popup opens now' : null" :icon="$announcement->look()['icon']" :color="$announcement->look()['accent']"
                                  :summary="$announcement->look()['label'].' · '.$place.' · '.$announcement->stateLabel()" :cells="[$announcement->look()['label'], $place, $announcement->stateLabel()]"
                                  first="first, so its popup opens before the others" confirm="The announcement and its poster will be deleted for good.">
                    @if ($announcement->image_path)
                        <x-photo :path="$announcement->image_path" alt="" :widths="[640]" sizes="18rem" draggable="false" class="h-full w-full object-cover" />
                    @endif
                </x-admin.list-row>
            @endforeach
        </x-admin.list-table>
        <p class="mt-4 text-muted">If several popups are live, only the first one in this list opens.</p>
    @endif
@endsection
