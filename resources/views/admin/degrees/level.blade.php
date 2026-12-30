@extends('admin.layouts.app')

@section('title', $level->exists ? 'Edit '.$level->name : 'Add level')
@section('page-title', $level->exists ? 'Edit level' : 'Add level')

@section('content')
    <a href="{{ route('admin.degree-faculties.index') }}" class="-mt-2 mb-2 inline-flex min-h-11 items-center gap-1.5 font-medium text-accent"><x-admin.icon name="chevron" class="h-4 w-4 rotate-90" /> Degree programs</a>

    <form action="{{ $level->exists ? route('admin.degree-levels.update', $level) : route('admin.degree-levels.store') }}" method="POST" data-warn-unsaved class="panel max-w-3xl">
        @csrf
        @if ($level->exists)
            @method('PUT')
        @endif
        <div class="space-y-5 p-5">
            <x-admin.field label="Name" name="name" :value="$level->name" required maxlength="100" hint="For example BS degrees." />
            <x-admin.field label="Programs" name="programs" type="textarea" :value="implode(PHP_EOL, $level->programs)" required rows="8" maxlength="10000" class="max-h-[28rem]" hint="One program per line. To link a program to its page on vu.edu.pk, write it as: Name | https://address" />
            <x-admin.field label="Details link (optional)" name="url" type="url" :value="$level->url" maxlength="255" placeholder="https://" hint="A page on vu.edu.pk about these programs." />
            <label class="flex min-h-10 items-center gap-2.5 font-medium">
                <input type="checkbox" name="is_active" value="1" @checked($errors->any() ? old('is_active') : $level->is_active) class="h-4 w-4 accent-accent"> Show on the website
            </label>
        </div>
        <div class="flex justify-end gap-2 border-t border-line px-5 py-3">
            <a href="{{ route('admin.degree-faculties.index') }}" class="admin-btn min-h-10">Cancel</a>
            <button type="submit" class="admin-btn admin-btn-primary min-h-10">{{ $level->exists ? 'Save level' : 'Add level' }}</button>
        </div>
    </form>
@endsection
