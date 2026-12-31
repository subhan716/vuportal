@extends('admin.layouts.app')

@php($heading = ($item->exists ? 'Edit ' : 'Add ').($isLink ? 'link' : 'date'))
@section('title', $heading)
@section('page-title', $heading)

@section('content')
    <a href="{{ route('admin.important-dates.index') }}" class="-mt-2 mb-2 inline-flex min-h-11 items-center gap-1.5 font-medium text-accent"><x-admin.icon name="chevron" class="h-4 w-4 rotate-90" /> All dates and links</a>

    <x-admin.banner :title="$item->title ?? ($isLink ? 'New link' : 'New date')" :icon="$isLink ? 'external' : 'calendar'" tone="navy" preview="title">
        @if ($item->exists)
            <span class="banner-pill"><span aria-hidden="true" class="h-2 w-2 rounded-full {{ $item->is_active ? 'bg-emerald-400' : 'bg-amber-400' }}"></span> {{ $item->is_active ? 'Shown on the website' : 'Hidden' }}</span>
            @if ($item->countdown())
                <span class="banner-pill">{{ $item->countdown() }}</span>
            @endif
        @else
            {{ $isLink ? 'A link to a page that students need.' : 'A deadline, a holiday or the start of something.' }}
        @endif
    </x-admin.banner>

    <div class="mt-5 grid items-start gap-5 xl:grid-cols-[minmax(0,1fr)_24rem]">
        <form action="{{ $item->exists ? route('admin.important-dates.update', $item) : route('admin.important-dates.store') }}" method="POST" data-warn-unsaved data-live-preview class="min-w-0">
            @csrf
            @if ($item->exists)
                @method('PUT')
            @endif
            <input type="hidden" name="type" value="{{ $isLink ? 'link' : 'date' }}">
            <x-admin.card title="Details" icon="edit" tone="blue">
                <div class="space-y-5">
                    @unless ($isLink)
                        <x-admin.field label="Date" name="date" type="date" :value="$item->calendarDate()?->format('Y-m-d')" required class="max-w-60" />
                    @endunless
                    <x-admin.field :label="$isLink ? 'Name' : 'What happens'" name="title" :value="$item->title" required maxlength="255" />
                    <x-admin.field :label="$isLink ? 'Web address' : 'Web address (optional)'" name="url" type="url" :value="$item->url" :required="$isLink" maxlength="255" placeholder="https://" :hint="$isLink ? null : 'Visitors who click the date go here.'" />
                    <div class="rounded-xl bg-canvas p-4">
                        <x-admin.switch name="is_active" label="Show on the website" :on="'Visitors can see this '.($isLink ? 'link' : 'date').'.'" :off="'Only admins can see this '.($isLink ? 'link' : 'date').'.'" :checked="$errors->any() ? old('is_active') : $item->is_active" />
                    </div>
                </div>
            </x-admin.card>
            <x-admin.save-bar :cancel="route('admin.important-dates.index')" label="Save" />
        </form>

        <x-admin.card title="Where it appears" icon="eye" tone="teal">
            @if ($isLink)
                <p>Under <strong>Useful links</strong>, at the bottom of every page except the homepage and Admissions.</p>
            @else
                <div class="mb-5 flex items-center gap-4 rounded-xl bg-canvas p-4">
                    <x-admin.date-leaf :date="rescue(fn () => \Illuminate\Support\Carbon::createFromFormat('!Y-m-d', old('date')), $item->calendarDate(), false)" data-preview-date="date" />
                    <p data-preview-text="title" data-preview-empty="What happens" class="min-w-0 font-semibold wrap-anywhere">{{ old('title', $item->title) ?: 'What happens' }}</p>
                </div>
                <ul class="space-y-2.5">
                    @foreach (['On the homepage and Admissions pages', 'At the bottom of the other pages', 'In the yellow bar on the homepage, while it is the nearest date'] as $place)
                        <li class="flex gap-2"><x-admin.icon name="check" class="mt-0.5 text-teal-700" /> {{ $place }}</li>
                    @endforeach
                </ul>
                <p class="mt-4 text-muted">Once the date is over, it stays on the website marked as passed.</p>
            @endif
        </x-admin.card>
    </div>
@endsection
