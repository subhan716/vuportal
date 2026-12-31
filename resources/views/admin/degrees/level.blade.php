@extends('admin.layouts.app')

@section('title', $level->exists ? 'Edit '.$level->name : 'Add level')
@section('page-title', $level->exists ? 'Edit level' : 'Add level')

@section('content')
    <a href="{{ route('admin.degree-faculties.index') }}" class="-mt-2 mb-2 inline-flex min-h-11 items-center gap-1.5 font-medium text-accent"><x-admin.icon name="chevron" class="h-4 w-4 rotate-90" /> Degree programs</a>

    <x-admin.banner :title="$level->name ?? 'New level'" icon="graduation" tone="navy" preview="name">
        @if ($level->exists)
            <span class="banner-pill"><span aria-hidden="true" class="h-2 w-2 rounded-full {{ $level->is_active ? 'bg-emerald-400' : 'bg-amber-400' }}"></span> {{ $level->is_active ? 'Shown on the website' : 'Hidden' }}</span>
            <span class="banner-pill">{{ count($level->programs) }} {{ Str::plural('program', count($level->programs)) }}</span>
        @else
            A level of study with all its programs, such as BS degrees.
        @endif
    </x-admin.banner>

    <div class="mt-5 grid items-start gap-5 xl:grid-cols-[minmax(0,1fr)_24rem]">
        <form action="{{ $level->exists ? route('admin.degree-levels.update', $level) : route('admin.degree-levels.store') }}" method="POST" data-warn-unsaved data-live-preview class="min-w-0">
            @csrf
            @if ($level->exists)
                @method('PUT')
            @endif
            <x-admin.card title="Details" icon="edit" tone="blue">
                <div class="space-y-5">
                    <x-admin.field label="Name" name="name" :value="$level->name" required maxlength="100" />
                    <x-admin.field label="Programs" name="programs" type="textarea" :value="implode(PHP_EOL, $level->programs)" required rows="8" maxlength="10000" class="max-h-[28rem] min-h-48" hint="One program per line." />
                    <x-admin.field label="Details link (optional)" name="url" type="url" :value="$level->url" maxlength="255" placeholder="https://" hint="A page on vu.edu.pk about these programs." />
                    <div class="rounded-xl bg-canvas p-4">
                        <x-admin.switch name="is_active" label="Show on the website" on="Visitors can see these programs." off="Only admins can see these programs." :checked="$errors->any() ? old('is_active') : $level->is_active" />
                    </div>
                </div>
            </x-admin.card>
            <x-admin.save-bar :cancel="route('admin.degree-faculties.index')" :label="$level->exists ? 'Save level' : 'Add level'" />
        </form>
        <x-admin.card title="Writing the programs" icon="info" tone="teal">
            <p>Write one program on each line.</p>
            <p class="mt-3">To link a program to its page on vu.edu.pk, add a line like this and the address:</p>
            <p class="mt-3 rounded-xl bg-canvas p-3 font-medium wrap-anywhere">BS Computer Science | https://www.vu.edu.pk/…</p>
            <p class="mt-3 text-muted">Visitors see only the name, and it opens the address.</p>
        </x-admin.card>
    </div>
@endsection
