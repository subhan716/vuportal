@extends('admin.layouts.app')

@php($heading = ($item->exists ? 'Edit ' : 'Add ').($isLink ? 'link' : 'date'))
@section('title', $heading)
@section('page-title', $heading)

@section('content')
    <form action="{{ $item->exists ? route('admin.important-dates.update', $item) : route('admin.important-dates.store') }}" method="POST" class="panel max-w-xl">
        @csrf
        @if ($item->exists)
            @method('PUT')
        @endif
        <input type="hidden" name="type" value="{{ $isLink ? 'link' : 'date' }}">
        <div class="space-y-5 p-5">
            @unless ($isLink)
                <x-admin.field label="Date" name="date" type="date" :value="$item->calendarDate()?->format('Y-m-d')" required class="max-w-52" />
            @endunless
            <x-admin.field :label="$isLink ? 'Name' : 'What happens'" name="title" :value="$item->title" required maxlength="255" />
            <x-admin.field :label="$isLink ? 'Web address' : 'Web address (optional)'" name="url" type="url" :value="$item->url" :required="$isLink" maxlength="255" placeholder="https://" :hint="$isLink ? null : 'Visitors who click the date go here.'" />
            <label class="flex min-h-10 items-center gap-2.5 font-medium">
                <input type="checkbox" name="is_active" value="1" @checked($errors->any() ? old('is_active') : $item->is_active) class="h-4 w-4 accent-accent"> Show on the website
            </label>
        </div>
        <div class="flex justify-end gap-2 border-t border-line px-5 py-3">
            <a href="{{ route('admin.important-dates.index') }}" class="admin-btn min-h-10">Cancel</a>
            <button type="submit" class="admin-btn admin-btn-primary min-h-10">Save</button>
        </div>
    </form>
@endsection
