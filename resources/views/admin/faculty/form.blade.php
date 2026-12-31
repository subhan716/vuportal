@extends('admin.layouts.app')

@section('title', $member->exists ? 'Edit '.$member->name : 'Add person')
@section('page-title', $member->exists ? 'Edit person' : 'Add person')

@section('content')
    <a href="{{ \App\Services\AdminList::url('faculty') }}" class="-mt-2 mb-2 inline-flex min-h-11 items-center gap-1.5 font-medium text-accent"><x-admin.icon name="chevron" class="h-4 w-4 rotate-90" /> Faculty and staff</a>

    <x-admin.banner :title="$member->name ?? 'New person'" icon="users" tone="navy" preview="name">
        @if ($member->exists)
            <span class="banner-pill"><span aria-hidden="true" class="h-2 w-2 rounded-full {{ $member->is_active ? 'bg-emerald-400' : 'bg-amber-400' }}"></span> {{ $member->is_active ? 'Shown on the website' : 'Hidden' }}</span>
        @else
            New people go to the end of the list. You can drag them higher afterwards.
        @endif
        @if ($member->exists && $member->is_active)
            <x-slot:actions>
                <a href="{{ route('campus.faculty') }}" target="_blank" class="banner-btn">See the page <x-admin.icon name="external" class="h-4 w-4" /></a>
            </x-slot:actions>
        @endif
    </x-admin.banner>

    <form action="{{ $member->exists ? route('admin.faculty.update', $member) : route('admin.faculty.store') }}" method="POST" data-warn-unsaved data-live-preview class="mt-5">
        @csrf
        @if ($member->exists)
            @method('PUT')
        @endif
        <div class="grid items-start gap-5 lg:grid-cols-[minmax(0,1fr)_22rem]">
            <x-admin.card title="Details" icon="edit" tone="blue" class="min-w-0">
                <div class="grid gap-5 sm:grid-cols-2">
                    <x-admin.field label="Name" name="name" :value="$member->name" required maxlength="150" />
                    <x-admin.field label="Job title" name="designation" :value="$member->designation" required maxlength="150" />
                    <x-admin.field label="Qualification (optional)" name="qualification" :value="$member->qualification" maxlength="150" />
                    <x-admin.field label="Area (optional)" name="department" :value="$member->department" maxlength="150" placeholder="Networks and Hardware" />
                    <div class="sm:col-span-2"><x-admin.field label="Email (optional)" name="email" type="email" :value="$member->email" maxlength="150" hint="Visitors can see this address." /></div>
                    <div class="rounded-xl bg-canvas p-4 sm:col-span-2">
                        <x-admin.switch name="is_active" label="Show on the website" on="Visitors can see this person." off="Only admins can see this person." :checked="(bool) ($errors->any() ? old('is_active') : $member->is_active)" />
                    </div>
                </div>
            </x-admin.card>
            <x-admin.card title="On the Faculty page" icon="eye" tone="teal" description="Changes as you type.">
                <p data-preview-text="name" data-preview-empty="Name" class="text-xl leading-tight font-medium tracking-tight wrap-anywhere">{{ old('name', $member->name) ?: 'Name' }}</p>
                <p data-preview-text="designation" data-preview-empty="Job title" class="mt-1 wrap-anywhere text-muted">{{ old('designation', $member->designation) ?: 'Job title' }}</p>
                <dl class="mt-4 space-y-3 border-t border-line pt-4">
                    @foreach (['qualification' => 'faculty_qualification_label', 'department' => 'faculty_area_label'] as $name => $label)
                        <div>
                            <dt class="text-muted">{{ $labels->text($label) }}</dt>
                            <dd data-preview-text="{{ $name }}" data-preview-empty="{{ $labels->text('faculty_missing') }}" class="font-medium wrap-anywhere">{{ old($name, $member->$name) ?: $labels->text('faculty_missing') }}</dd>
                        </div>
                    @endforeach
                    <div @if (blank(old('email', $member->email))) hidden @endif>
                        <dt class="text-muted">{{ $labels->text('label_email') }}</dt>
                        <dd data-preview-text="email" class="font-medium wrap-anywhere text-accent">{{ old('email', $member->email) }}</dd>
                    </div>
                </dl>
            </x-admin.card>
        </div>
        <x-admin.save-bar :cancel="\App\Services\AdminList::url('faculty')" :label="$member->exists ? 'Save person' : 'Add person'" />
    </form>
@endsection
