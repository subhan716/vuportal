@extends('admin.layouts.app')

@section('title', 'Your profile')
@section('page-title', 'Your profile')

@section('content')
    <x-admin.banner :title="$user->name" icon="users" tone="navy" preview="name">
        <span class="banner-pill wrap-anywhere">{{ $user->email }}</span>
        <span class="banner-pill">{{ Str::ucfirst(str_replace('_', ' ', $user->role)) }}</span>
    </x-admin.banner>

    <div class="mt-5 grid items-start gap-5 lg:grid-cols-2">
        <div class="min-w-0 space-y-5">
            <x-admin.card title="Personal details" icon="edit" tone="blue" description="Other admins see your name in the activity log.">
            <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data" data-live-preview>
                @csrf
                @method('PUT')
                <div class="space-y-5">
                    <div data-photo data-photo-limit="3" class="flex flex-wrap items-center gap-4">
                        <span class="relative flex h-20 w-20 shrink-0 items-center justify-center overflow-hidden rounded-full bg-accent-soft text-2xl font-semibold text-accent">
                            <span aria-hidden="true">{{ Str::upper(Str::substr($user->name, 0, 1)) }}</span>
                            <img data-photo-preview src="{{ $user->avatar_path ? asset($user->avatar_path) : '' }}" alt="Your photo" @if (! $user->avatar_path) hidden @endif class="absolute inset-0 h-full w-full object-cover">
                        </span>
                        <div class="min-w-0">
                            <div class="flex flex-wrap gap-2">
                                <label for="avatar" class="admin-btn min-h-10 cursor-pointer has-focus-visible:outline-2 has-focus-visible:outline-offset-2 has-focus-visible:outline-accent">
                                    <input id="avatar" type="file" name="avatar" accept="image/jpeg,image/png,image/webp" data-photo-input aria-describedby="avatar-hint" @error('avatar') aria-invalid="true" @enderror class="sr-only">
                                    {{ $user->avatar_path ? 'Change photo' : 'Add photo' }}
                                </label>
                                @if ($user->avatar_path)
                                    <button type="submit" form="remove-photo" class="admin-btn min-h-10">Remove</button>
                                @endif
                            </div>
                            <p id="avatar-hint" data-photo-hint aria-live="polite" class="mt-2 {{ $errors->has('avatar') ? 'text-red-700' : 'text-muted' }}">{{ $errors->first('avatar') ?: 'JPG, PNG or WebP, up to 3 MB.' }}</p>
                        </div>
                    </div>
                    <x-admin.field label="Name" name="name" :value="$user->name" required maxlength="120" autocomplete="name" />
                    <p class="text-muted">
                        @if ($user->role === 'super_admin')
                            You can change your email in <a href="{{ route('admin.users.edit', $user) }}" class="font-medium text-accent hover:underline">Admin users</a>.
                        @else
                            Ask a super admin to change your email or role.
                        @endif
                    </p>
                </div>
                <div class="mt-5 flex justify-end">
                    <button type="submit" class="admin-btn admin-btn-primary min-h-10">Save details</button>
                </div>
            </form>
            @if ($user->avatar_path)
                <form id="remove-photo" action="{{ route('admin.profile.avatar.destroy') }}" method="POST" data-confirm="Your initial will be shown instead." data-confirm-title="Remove your photo?" data-confirm-action="Remove">
                    @csrf
                    @method('DELETE')
                </form>
            @endif
            </x-admin.card>

            @if ($devices !== null)
                <x-admin.card title="Signed-in devices" icon="shield" tone="teal" description="If you don't recognize one, sign it out and change your password.">
                <ul class="divide-y divide-line">
                    @foreach ($devices as $device)
                        <li class="flex items-center justify-between gap-4 py-3 first:pt-0 last:pb-0">
                            <div class="min-w-0">
                                <p class="font-medium">{{ $device['name'] }}</p>
                                <p class="wrap-anywhere text-muted">{{ $device['ip'] ?? 'Unknown address' }}</p>
                            </div>
                            <p class="shrink-0 text-right {{ $device['current'] ? 'font-medium text-emerald-700' : 'text-muted' }}">@if ($device['current']) This device @else Last active<br><x-admin.time :at="$device['seen']" /> @endif</p>
                        </li>
                    @endforeach
                </ul>
                @if (count($devices) > 1)
                    <form action="{{ route('admin.profile.devices.destroy') }}" method="POST" data-confirm="You stay signed in here. Every other device will need your password again." data-confirm-title="Sign out other devices?" data-confirm-action="Sign out" class="mt-4 flex justify-end">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="admin-btn min-h-10">Sign out other devices</button>
                    </form>
                @endif
                </x-admin.card>
            @endif
        </div>

        <x-admin.card title="Password" icon="lock" tone="gold" description="Changing it signs you out on every other device." class="min-w-0">
            <form action="{{ route('admin.profile.password') }}" method="POST">
                @csrf
                @method('PUT')
                <input type="text" name="username" value="{{ $user->email }}" autocomplete="username" readonly hidden>
                <div class="space-y-5">
                    <x-admin.field label="Current password" name="current_password" type="password" bag="password" required maxlength="200" autocomplete="current-password" />
                    <x-admin.field label="New password" name="password" type="password" bag="password" required minlength="12" maxlength="200" autocomplete="new-password" hint="At least 12 characters, with letters and numbers." />
                    <x-admin.field label="Repeat new password" name="password_confirmation" type="password" bag="password" required maxlength="200" autocomplete="new-password" />
                </div>
                <div class="mt-5 flex justify-end">
                    <button type="submit" class="admin-btn admin-btn-primary min-h-10">Change password</button>
                </div>
            </form>
        </x-admin.card>
    </div>
@endsection
