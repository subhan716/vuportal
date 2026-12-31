@extends('admin.layouts.app')

@section('title', 'Confirm your password')
@section('page-title', 'Confirm your password')

@section('content')
    <x-admin.card title="Confirm it's you" icon="lock" tone="navy" description="Admin accounts are protected. Enter your password to continue." class="mx-auto mt-6 max-w-md">
        <form action="{{ route('admin.password.confirm.store') }}" method="POST">
            @csrf
            <input type="text" name="username" value="{{ auth()->user()->email }}" autocomplete="username" readonly hidden>
            <x-admin.field label="Your password" name="password" type="password" required maxlength="200" autocomplete="current-password" autofocus />
            <div class="mt-5 flex justify-end gap-2">
                <a href="{{ route('admin.dashboard') }}" class="admin-btn min-h-10">Cancel</a>
                <button type="submit" class="admin-btn admin-btn-primary min-h-10">Continue</button>
            </div>
        </form>
    </x-admin.card>
@endsection
