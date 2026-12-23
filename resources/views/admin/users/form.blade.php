@extends('admin.layouts.app')

@section('title', $user->exists ? 'Edit '.$user->name : 'Add admin')
@section('page-title', $user->exists ? 'Edit admin' : 'Add admin')

@php($isSelf = $user->is(auth()->user()))

@section('content')
    <a href="{{ route('admin.users.index') }}" class="-mt-2 mb-2 inline-flex min-h-11 items-center gap-1.5 font-medium text-accent"><x-admin.icon name="chevron" class="h-4 w-4 rotate-90" /> Admin users</a>

    <form action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}" method="POST" autocomplete="off" data-warn-unsaved class="panel max-w-3xl">
        @csrf
        @if ($user->exists)
            @method('PUT')
        @endif
        <div class="grid gap-5 p-5 sm:grid-cols-2">
            <x-admin.field label="Name" name="name" :value="$user->name" required maxlength="120" />
            <x-admin.field label="Email" name="email" type="email" :value="$user->email" required maxlength="150" hint="Used to sign in." />

            @if ($user->role === 'super_admin')
                <div class="sm:col-span-2">
                    <input type="hidden" name="role" value="super_admin">
                    <p class="font-medium">{{ $user->roleLabel() }}</p>
                    <p class="text-muted">{{ \App\Models\User::ROLES['super_admin']['description'] }} This role cannot be changed or turned off.</p>
                </div>
            @else
                <fieldset class="min-w-0 sm:col-span-2">
                    <legend class="mb-1.5 font-medium">Role</legend>
                    <div class="grid gap-3 sm:grid-cols-2">
                        @foreach (Arr::except(\App\Models\User::ROLES, 'super_admin') as $role => $details)
                            <label class="flex cursor-pointer gap-3 rounded-md border border-line p-3.5 hover:border-ink has-checked:border-accent has-checked:bg-accent-soft">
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

            @if ($isSelf)
                <p class="text-muted sm:col-span-2">To change your own password, go to <a href="{{ route('admin.profile.edit') }}" class="font-medium text-accent hover:underline">your profile</a>.</p>
            @else
                <x-admin.field :label="$user->exists ? 'New password (optional)' : 'Password'" name="password" type="password" :required="! $user->exists" autocomplete="new-password"
                               :hint="$user->exists ? 'Leave empty to keep the current one. A new password signs them out everywhere.' : 'At least 12 characters, with letters and numbers.'" />
                <x-admin.field label="Repeat the password" name="password_confirmation" type="password" :required="! $user->exists" autocomplete="new-password" />
            @endif

            @if ($user->role !== 'super_admin')
                <label class="flex min-h-10 items-center gap-2.5 font-medium sm:col-span-2">
                    <input type="checkbox" name="is_active" value="1" @checked($errors->any() ? old('is_active') : $user->is_active) class="h-4 w-4 accent-accent"> Can sign in
                </label>
            @endif
        </div>
        <div class="flex justify-end gap-2 border-t border-line px-5 py-3">
            <a href="{{ route('admin.users.index') }}" class="admin-btn min-h-10">Cancel</a>
            <button type="submit" class="admin-btn admin-btn-primary min-h-10">{{ $user->exists ? 'Save admin' : 'Add admin' }}</button>
        </div>
    </form>
@endsection
