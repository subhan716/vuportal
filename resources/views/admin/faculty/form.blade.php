@extends('admin.layouts.app')

@section('title', $member->exists ? 'Edit '.$member->name : 'Add person')
@section('page-title', $member->exists ? 'Edit person' : 'Add person')

@section('content')
    <a href="{{ \App\Services\AdminList::url('faculty') }}" class="-mt-2 mb-2 inline-flex min-h-11 items-center gap-1.5 font-medium text-accent"><x-admin.icon name="chevron" class="h-4 w-4 rotate-90" /> Faculty and staff</a>

    <form action="{{ $member->exists ? route('admin.faculty.update', $member) : route('admin.faculty.store') }}" method="POST" data-warn-unsaved class="panel max-w-3xl">
        @csrf
        @if ($member->exists)
            @method('PUT')
        @endif
        <div class="grid gap-5 p-5 sm:grid-cols-2">
            <x-admin.field label="Name" name="name" :value="$member->name" required maxlength="150" />
            <x-admin.field label="Job title" name="designation" :value="$member->designation" required maxlength="150" />
            <x-admin.field label="Qualification" name="qualification" :value="$member->qualification" maxlength="150" hint="If empty, the site says Not listed." />
            <x-admin.field label="Area" name="department" :value="$member->department" maxlength="150" hint="For example Networks and Hardware." />
            <x-admin.field label="Email (optional)" name="email" type="email" :value="$member->email" maxlength="150" hint="Visitors can see this address." />
            <label class="flex min-h-10 items-center gap-2.5 font-medium sm:col-span-2">
                <input type="checkbox" name="is_active" value="1" @checked($errors->any() ? old('is_active') : $member->is_active) class="h-4 w-4 accent-accent"> Show on the website
            </label>
        </div>
        <div class="flex justify-end gap-2 border-t border-line px-5 py-3">
            <a href="{{ \App\Services\AdminList::url('faculty') }}" class="admin-btn min-h-10">Cancel</a>
            <button type="submit" class="admin-btn admin-btn-primary min-h-10">{{ $member->exists ? 'Save person' : 'Add person' }}</button>
        </div>
    </form>
@endsection
