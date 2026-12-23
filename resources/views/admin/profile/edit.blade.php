@extends('admin.layouts.app')

@section('title', 'Your profile')
@section('page-title', 'Your profile')

@section('content')
    <div class="max-w-4xl">
        <x-admin.form-section title="Personal details" description="Other admins see your name in the activity log.">
            <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="space-y-5 p-5">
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
                    <dl class="grid gap-4 sm:grid-cols-2">
                        <div class="min-w-0">
                            <dt class="font-medium">Sign-in email</dt>
                            <dd class="mt-1 wrap-anywhere text-muted">{{ $user->email }}</dd>
                        </div>
                        <div>
                            <dt class="font-medium">Role</dt>
                            <dd class="mt-1 text-muted">{{ Str::ucfirst(str_replace('_', ' ', $user->role)) }}</dd>
                        </div>
                    </dl>
                    <p class="text-muted">
                        @if ($user->role === 'super_admin')
                            You can change your email in <a href="{{ route('admin.users.edit', $user) }}" class="font-medium text-accent hover:underline">Admin users</a>.
                        @else
                            Ask a super admin to change your email or role.
                        @endif
                    </p>
                </div>
                <div class="flex justify-end border-t border-line px-5 py-3">
                    <button type="submit" class="admin-btn admin-btn-primary min-h-10">Save details</button>
                </div>
            </form>
            @if ($user->avatar_path)
                <form id="remove-photo" action="{{ route('admin.profile.avatar.destroy') }}" method="POST" data-confirm="Your initial will be shown instead." data-confirm-title="Remove your photo?" data-confirm-action="Remove">
                    @csrf
                    @method('DELETE')
                </form>
            @endif
        </x-admin.form-section>

        <x-admin.form-section title="Password" description="Changing it signs you out on every other device.">
            <form action="{{ route('admin.profile.password') }}" method="POST">
                @csrf
                @method('PUT')
                <input type="text" name="username" value="{{ $user->email }}" autocomplete="username" readonly hidden>
                <div class="space-y-5 p-5">
                    <x-admin.field label="Current password" name="current_password" type="password" bag="password" required maxlength="200" autocomplete="current-password" />
                    <x-admin.field label="New password" name="password" type="password" bag="password" required minlength="12" maxlength="200" autocomplete="new-password" hint="At least 12 characters, with letters and numbers." />
                    <x-admin.field label="Repeat new password" name="password_confirmation" type="password" bag="password" required maxlength="200" autocomplete="new-password" />
                </div>
                <div class="flex justify-end border-t border-line px-5 py-3">
                    <button type="submit" class="admin-btn admin-btn-primary min-h-10">Change password</button>
                </div>
            </form>
        </x-admin.form-section>

        @if ($devices !== null)
            <x-admin.form-section title="Signed-in devices" description="If you don't recognize one, sign it out and change your password.">
                <ul>
                    @foreach ($devices as $device)
                        <li class="flex items-center justify-between gap-4 border-line px-5 py-3.5 not-last:border-b">
                            <div class="min-w-0">
                                <p class="font-medium">{{ $device['name'] }}</p>
                                <p class="wrap-anywhere text-muted">{{ $device['ip'] ?? 'Unknown address' }}</p>
                            </div>
                            <p class="shrink-0 text-right {{ $device['current'] ? 'font-medium text-emerald-700' : 'text-muted' }}">@if ($device['current']) This device @else Last active<br><x-admin.time :at="$device['seen']" /> @endif</p>
                        </li>
                    @endforeach
                </ul>
                @if (count($devices) > 1)
                    <form action="{{ route('admin.profile.devices.destroy') }}" method="POST" data-confirm="You stay signed in here. Every other device will need your password again." data-confirm-title="Sign out other devices?" data-confirm-action="Sign out" class="flex justify-end border-t border-line px-5 py-3">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="admin-btn min-h-10">Sign out other devices</button>
                    </form>
                @endif
            </x-admin.form-section>
        @endif
    </div>
@endsection
