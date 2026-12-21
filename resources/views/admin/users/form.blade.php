@extends('admin.layouts.app')

@section('title', $user->exists ? 'Edit Admin User' : 'Create Admin User')
@section('page-title', $user->exists ? 'Edit Admin User' : 'Create Admin User')

@section('content')
<div class="max-w-xl bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
    @if ($errors->any())
        <div class="mb-4 p-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-xs">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}" method="POST" class="space-y-4">
        @csrf
        @if ($user->exists) @method('PUT') @endif

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Full Name</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Password {{ $user->exists ? '(optional)' : '' }}</label>
                <input type="password" name="password" {{ $user->exists ? '' : 'required' }} class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Confirm Password</label>
                <input type="password" name="password_confirmation" {{ $user->exists ? '' : 'required' }} class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Role</label>
            @if ($user->exists && $user->role === 'super_admin')
                <input type="text" value="Super Admin" disabled class="w-full px-3 py-2 rounded-lg border border-slate-200 bg-slate-50 text-slate-500 text-sm cursor-not-allowed">
                <input type="hidden" name="role" value="super_admin">
            @else
                <select name="role" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm">
                    @foreach (['content_manager' => 'Content Manager', 'inquiry_officer' => 'Inquiry Officer'] as $val => $lbl)
                        <option value="{{ $val }}" @selected(old('role', $user->role) === $val)>{{ $lbl }}</option>
                    @endforeach
                </select>
            @endif
        </div>

        @if (!$user->exists || $user->role !== 'super_admin')
            <label class="flex items-center gap-2 text-xs font-semibold text-slate-700">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $user->exists ? $user->is_active : true))>
                <span>Active Account</span>
            </label>
        @else
            <input type="hidden" name="is_active" value="1">
        @endif

        <div class="flex gap-3 pt-2">
            <button type="submit" class="px-5 py-2 rounded-lg bg-[#003366] hover:bg-[#0066cc] text-white text-xs font-bold cursor-pointer">Save</button>
            <a href="{{ route('admin.users.index') }}" class="px-5 py-2 rounded-lg bg-slate-100 text-slate-700 text-xs font-bold">Cancel</a>
        </div>
    </form>
</div>
@endsection
