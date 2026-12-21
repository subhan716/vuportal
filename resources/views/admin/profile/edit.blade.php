@extends('admin.layouts.app')

@section('title', 'My Profile')
@section('page-title', 'My Profile & Security')

@section('content')
<div class="max-w-xl bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-5">
    @if ($errors->any())
        <div class="p-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs">{{ $errors->first() }}</div>
    @endif

    <div class="flex items-center justify-between border-b border-slate-100 pb-4">
        <div class="flex items-center gap-4">
            <img id="avatar-preview"
                 src="{{ $user->avatar_path ? asset($user->avatar_path) : asset('images/cci-logo.jpg') }}"
                 alt="{{ $user->name }}"
                 class="w-16 h-16 rounded-full object-cover border-2 border-slate-200 shadow-sm shrink-0">
            <div>
                <h2 class="text-base font-extrabold text-slate-900">{{ $user->name }}</h2>
                <p class="text-xs text-slate-500 uppercase tracking-wider">{{ str_replace('_', ' ', $user->role) }}</p>
            </div>
        </div>

        <button type="button" id="unlock-profile-btn"
                class="px-4 py-2 rounded-xl bg-[#003366] hover:bg-[#0066cc] text-white text-xs font-bold shadow-sm cursor-pointer transition">
            <i class="fa fa-pencil mr-1"></i> Edit Profile
        </button>
    </div>

    <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data" id="profile-form" class="space-y-4">
        @csrf
        @method('PUT')

        <div id="avatar-upload-row" class="hidden">
            <label class="inline-block px-3.5 py-1.5 rounded-lg bg-slate-100 hover:bg-[#0066cc] hover:text-white text-slate-700 text-xs font-bold cursor-pointer transition">
                Change Profile Photo
                <input type="file" name="avatar" accept="image/*" class="hidden profile-field" disabled
                       onchange="const f=this.files[0]; if(f){document.getElementById('avatar-preview').src=URL.createObjectURL(f);}">
            </label>
            <span class="text-[11px] text-slate-400 ml-2">JPG, PNG, WEBP up to 3MB</span>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Full Name</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required disabled
                   class="profile-field w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 text-slate-600 text-sm disabled:cursor-not-allowed">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Email Address</label>
            <input type="email" value="{{ $user->email }}" disabled class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 text-slate-500 text-sm cursor-not-allowed">
        </div>

        <div id="password-section" class="hidden space-y-4 pt-2">
            <hr class="border-slate-100">
            <p class="text-xs font-bold text-slate-500 uppercase">Change Password (Optional)</p>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Current Password</label>
                <input type="password" name="current_password" disabled class="profile-field w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">New Password</label>
                    <input type="password" name="password" disabled class="profile-field w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Confirm New Password</label>
                    <input type="password" name="password_confirmation" disabled class="profile-field w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
            </div>
        </div>

        <div id="profile-actions" class="hidden flex gap-2.5 pt-2">
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#003366] hover:bg-[#0066cc] text-white text-xs font-bold cursor-pointer transition">
                Save Changes
            </button>
            <button type="button" id="cancel-profile-btn" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold cursor-pointer transition">
                Cancel
            </button>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const unlockBtn = document.getElementById('unlock-profile-btn');
        const cancelBtn = document.getElementById('cancel-profile-btn');
        const actions = document.getElementById('profile-actions');
        const avatarRow = document.getElementById('avatar-upload-row');
        const pwdSection = document.getElementById('password-section');
        const fields = document.querySelectorAll('.profile-field');

        const setEditing = (editing) => {
            fields.forEach((f) => {
                f.disabled = !editing;
                if (f.type !== 'file') {
                    f.classList.toggle('bg-slate-50', !editing);
                    f.classList.toggle('bg-white', editing);
                    f.classList.toggle('border-slate-200', !editing);
                    f.classList.toggle('border-slate-300', editing);
                }
            });
            actions.classList.toggle('hidden', !editing);
            avatarRow.classList.toggle('hidden', !editing);
            pwdSection.classList.toggle('hidden', !editing);
            unlockBtn.classList.toggle('hidden', editing);
        };

        unlockBtn?.addEventListener('click', () => setEditing(true));
        cancelBtn?.addEventListener('click', () => window.location.reload());
    });
</script>
@endsection
