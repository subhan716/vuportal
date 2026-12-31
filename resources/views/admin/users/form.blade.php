@extends('admin.layouts.app')

@section('title', $user->exists ? 'Edit '.$user->name : 'Add admin')
@section('page-title', $user->exists ? 'Edit admin' : 'Add admin')

@php($isSelf = $user->is(auth()->user()))
@php($isSuperAdmin = $user->role === 'super_admin')

@section('content')
    <a href="{{ route('admin.users.index') }}" class="-mt-2 mb-2 inline-flex min-h-11 items-center gap-1.5 font-medium text-accent"><x-admin.icon name="chevron" class="h-4 w-4 rotate-90" /> Admin users</a>

    <x-admin.banner :title="$user->name ?? 'New admin'" icon="shield" tone="navy" preview="name">
        @if ($user->exists)
            <span class="banner-pill"><span aria-hidden="true" class="h-2 w-2 rounded-full {{ $user->is_active ? 'bg-emerald-400' : 'bg-amber-400' }}"></span> {{ $user->is_active ? 'Can sign in' : 'Cannot sign in' }}</span>
            <span class="banner-pill">{{ $user->roleLabel() }}</span>
        @else
            They sign in with the email and password you enter here.
        @endif
        @if ($user->exists)
            <x-slot:actions>
                <a href="{{ route('admin.activity-logs.index', ['person' => $user->id]) }}" class="banner-btn banner-btn-quiet"><x-admin.icon name="history" class="h-4 w-4" /> See their activity</a>
            </x-slot:actions>
        @endif
    </x-admin.banner>

    <form action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}" method="POST" autocomplete="off" data-warn-unsaved data-live-preview class="mt-5">
        @csrf
        @if ($user->exists)
            @method('PUT')
        @endif
        <div class="grid items-start gap-5 lg:grid-cols-[minmax(0,1fr)_22rem]">
            <x-admin.card title="Details and role" icon="edit" tone="blue" class="min-w-0">
                <div class="grid gap-5 sm:grid-cols-2">
                    <x-admin.field label="Name" name="name" :value="$user->name" required maxlength="120" />
                    <x-admin.field label="Email" name="email" type="email" :value="$user->email" required maxlength="150" hint="Used to sign in." />
                    @if ($isSuperAdmin)
                        <div class="rounded-xl bg-canvas p-4 sm:col-span-2">
                            <input type="hidden" name="role" value="super_admin">
                            <p class="font-medium">{{ $user->roleLabel() }}</p>
                            <p class="text-muted">{{ \App\Models\User::ROLES['super_admin']['description'] }} This role cannot be changed or turned off.</p>
                        </div>
                    @else
                        <fieldset class="min-w-0 sm:col-span-2">
                            <legend class="mb-1.5 font-medium">Role</legend>
                            <div class="grid gap-3 sm:grid-cols-2">
                                @foreach (Arr::except(\App\Models\User::ROLES, 'super_admin') as $role => $details)
                                    <label class="choice-card items-start!">
                                        <input type="radio" name="role" value="{{ $role }}" @checked(old('role', $user->role) === $role) class="mt-0.5 h-4 w-4 shrink-0 accent-accent">
                                        <span><span class="block font-medium">{{ $details['label'] }}</span><span class="text-muted">{{ $details['description'] }}</span></span>
                                    </label>
                                @endforeach
                            </div>
                            @error('role')
                                <p class="mt-1.5 text-red-700">{{ $message }}</p>
                            @enderror
                        </fieldset>
                    @endif
                </div>
            </x-admin.card>

            <x-admin.card title="Signing in" icon="lock" tone="gold">
                <div class="space-y-5">
                    @if ($isSelf)
                        <p class="text-muted">To change your own password, go to <a href="{{ route('admin.profile.edit') }}" class="font-medium text-accent hover:underline">your profile</a>.</p>
                    @else
                        <x-admin.field :label="$user->exists ? 'New password (optional)' : 'Password'" name="password" type="password" :required="! $user->exists" autocomplete="new-password"
                                       :hint="$user->exists ? 'Leave empty to keep the current one. A new password signs them out everywhere.' : 'At least 12 characters, with letters and numbers.'" />
                        <x-admin.field label="Repeat the password" name="password_confirmation" type="password" :required="! $user->exists" autocomplete="new-password" />
                    @endif
                    @if (! $isSuperAdmin)
                        <div class="rounded-xl bg-canvas p-4">
                            <x-admin.switch name="is_active" label="Can sign in" on="They can use this panel." off="The account is turned off." :checked="(bool) ($errors->any() ? old('is_active') : $user->is_active)" />
                        </div>
                    @endif
                </div>
            </x-admin.card>
        </div>
        <x-admin.save-bar :cancel="route('admin.users.index')" :label="$user->exists ? 'Save admin' : 'Add admin'" />
    </form>
@endsection
