@extends('admin.layouts.app')

@section('title', 'Confirm your password')
@section('page-title', 'Confirm your password')

@section('content')
    <form action="{{ route('admin.password.confirm.store') }}" method="POST" class="panel max-w-md">
        @csrf
        <input type="text" name="username" value="{{ auth()->user()->email }}" autocomplete="username" readonly hidden>
        <div class="space-y-5 p-5">
            <p class="text-muted">Admin accounts are protected. Enter your password to continue.</p>
            <x-admin.field label="Your password" name="password" type="password" required maxlength="200" autocomplete="current-password" autofocus />
        </div>
        <div class="flex justify-end gap-2 border-t border-line px-5 py-3">
            <a href="{{ route('admin.dashboard') }}" class="admin-btn min-h-10">Cancel</a>
            <button type="submit" class="admin-btn admin-btn-primary min-h-10">Continue</button>
        </div>
    </form>
@endsection
