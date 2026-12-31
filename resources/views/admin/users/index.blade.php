@extends('admin.layouts.app')

@section('title', 'Admin users')
@section('page-title', 'Admin users')

@section('content')
    <x-admin.banner title="Admin users" icon="shield" tone="navy" class="mb-5">
        <p>People who can sign in to this panel, and what each of them can do.</p>
        <x-slot:actions>
            <a href="{{ route('admin.users.create') }}" class="banner-btn"><x-admin.icon name="plus" class="h-4 w-4" /> Add admin</a>
        </x-slot:actions>
    </x-admin.banner>

    <div class="dash-card">
        <div aria-hidden="true" class="hidden grid-cols-[minmax(0,1fr)_9rem_10.5rem_5rem_7rem] items-center gap-x-3 border-b border-line px-4 py-2.5 text-xs font-medium text-muted md:grid">
            <span>Name</span><span>Role</span><span>Last sign-in</span><span>Access</span><span></span>
        </div>
        <ul class="divide-y divide-line">
            @foreach ($users as $user)
                @php($isSelf = $user->is(auth()->user()))
                <li class="grid grid-cols-[minmax(0,1fr)_auto] items-center gap-x-3 px-4 py-2.5 last:rounded-b-2xl hover:bg-canvas/60 md:grid-cols-[minmax(0,1fr)_9rem_10.5rem_5rem_7rem]">
                    <div class="flex min-w-0 items-center gap-3 max-md:items-start">
                        <x-admin.avatar :user="$user" />
                        <div class="min-w-0">
                            <p class="md:truncate"><a href="{{ route('admin.users.edit', $user) }}" class="font-semibold hover:text-accent hover:underline">{{ $user->name }}</a>@if ($isSelf)<span class="text-muted"> (you)</span>@endif</p>
                            <p class="wrap-anywhere text-muted md:truncate">{{ $user->email }}</p>
                            <p class="text-muted md:hidden">{{ $user->roleLabel() }}</p>
                            <p class="text-muted md:hidden">Last sign-in: @if ($user->last_login_at)<x-admin.time :at="$user->last_login_at" />@else never @endif</p>
                            <div class="mt-1.5 md:hidden"><x-admin.user-status :user="$user" /></div>
                        </div>
                    </div>
                    <p class="max-md:hidden">{{ $user->roleLabel() }}</p>
                    <p class="text-muted max-md:hidden">@if ($user->last_login_at)<x-admin.time :at="$user->last_login_at" />@else Never @endif</p>
                    <div class="max-md:hidden"><x-admin.user-status :user="$user" /></div>
                    <div class="flex items-center justify-end gap-1 max-md:self-start">
                        <a href="{{ route('admin.users.edit', $user) }}" aria-label="Edit {{ $user->name }}" class="admin-btn">Edit</a>
                        @if ($isSelf)
                            <span class="w-10 max-md:hidden"></span>
                        @else
                            <details data-menu class="relative">
                                <summary aria-label="More actions for {{ $user->name }}" class="grid h-10 w-10 list-none place-items-center rounded-md text-muted hover:bg-canvas hover:text-ink"><x-admin.icon name="more" /></summary>
                                <div class="panel absolute right-0 z-10 mt-1 w-52 p-1 shadow-lg">
                                    <a href="{{ route('admin.activity-logs.index', ['person' => $user->id]) }}" class="menu-item">See their activity</a>
                                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="mt-1 border-t border-line pt-1" data-confirm-title="Delete {{ $user->name }}?" data-confirm="They will no longer be able to sign in, and the activity log will keep their past work without their name. To stop access for a while, turn the account off instead.">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="menu-item text-red-700">Delete</button>
                                    </form>
                                </div>
                            </details>
                        @endif
                    </div>
                </li>
            @endforeach
        </ul>
    </div>
    <div class="mt-5">{{ $users->links('vendor.pagination.admin') }}</div>
@endsection
