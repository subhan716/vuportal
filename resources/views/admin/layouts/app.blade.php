@php
    $user = auth()->user();
    $newInquiries = $user->hasRole('inquiry_officer') ? \App\Models\ContactInquiry::where('status', 'new')->count() : 0;
    $navigation = \App\Services\AdminMenu::sidebar($user);
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Admin panel') - VU Sialkot admin</title>
    <link rel="icon" href="{{ asset(app(\App\Services\PortalLayout::class)->settings()->text('logo')) }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400..700&display=swap">
    @include('admin.layouts.theme')
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body>
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:bg-surface focus:px-3 focus:py-2">Skip to content</a>

    <div data-sidebar-backdrop hidden class="fixed inset-0 z-30 bg-black/50 lg:hidden"></div>
    <aside id="admin-sidebar" class="admin-sidebar fixed inset-y-0 left-0 z-40 flex w-64 flex-col lg:w-60">
        <div class="flex h-14 shrink-0 items-center justify-between gap-2 border-b border-line pr-2 pl-4">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 font-semibold">
                <img src="{{ asset(app(\App\Services\PortalLayout::class)->settings()->text('logo')) }}" alt="" width="28" height="28" class="h-7 w-7 rounded-full object-cover">
                VU Sialkot
            </a>
            <button type="button" data-sidebar-close aria-label="Close menu" class="flex h-11 w-11 items-center justify-center text-muted lg:hidden"><x-admin.icon name="close" /></button>
        </div>

        <nav aria-label="Admin" class="no-scrollbar flex-1 overflow-y-auto overscroll-contain px-3 py-4">
            @foreach ($navigation as ['heading' => $heading, 'links' => $links])
                @if ($heading)
                    <details data-nav-group="{{ Str::slug($heading) }}" class="nav-group" @if ($heading === 'Add or update' || in_array(true, array_column($links, 'active'), true)) open @endif>
                        <summary>{{ $heading }} <x-admin.icon name="chevron" class="h-4 w-4 shrink-0" /></summary>
                        @include('admin.layouts.nav-links')
                    </details>
                @else
                    @include('admin.layouts.nav-links')
                @endif
            @endforeach
            {{-- Runs before the menu is painted, so that groups do not jump. The group of the open page always stays open. --}}
            <script>
                try {
                    const savedGroups = JSON.parse(localStorage.getItem('admin-menu')) ?? {};
                    document.querySelectorAll('[data-nav-group]').forEach((group) => {
                        if (group.dataset.navGroup in savedGroups && !group.querySelector('[aria-current]')) {
                            group.open = savedGroups[group.dataset.navGroup];
                        }
                    });
                } catch {}
            </script>
        </nav>
    </aside>

    <div class="flex min-h-screen flex-col lg:pl-60">
        <header class="sticky top-0 z-20 flex h-14 items-center gap-2 border-b border-line bg-surface px-3 sm:px-6">
            <button type="button" data-sidebar-open aria-label="Open menu" aria-controls="admin-sidebar" aria-expanded="false" class="flex h-11 w-11 shrink-0 items-center justify-center lg:hidden"><x-admin.icon name="menu" /></button>
            <h1 class="min-w-0 flex-1 truncate text-base font-semibold">@yield('page-title', 'Dashboard')</h1>

            <button type="button" data-quick-open aria-keyshortcuts="Control+K Meta+K" class="flex min-h-11 items-center gap-2 rounded-md px-3 text-muted hover:text-ink sm:min-h-9 sm:border sm:border-line sm:hover:bg-canvas lg:w-56">
                <x-admin.icon name="search" class="sm:h-4 sm:w-4" /> <span class="max-sm:sr-only">Search</span>
                <kbd aria-hidden="true" class="ml-auto rounded border border-line px-1.5 font-sans text-xs leading-5 max-lg:hidden">Ctrl K</kbd>
            </button>
            <a href="{{ route('home') }}" target="_blank" class="admin-btn border-transparent text-muted max-sm:hidden">View website <x-admin.icon name="external" class="h-4 w-4" /></a>
            <button type="button" data-theme-toggle aria-pressed="false" aria-label="Dark mode" title="Dark mode" class="grid h-11 w-11 shrink-0 place-items-center rounded-md text-muted hover:bg-canvas hover:text-ink sm:h-9 sm:w-9">
                <x-admin.icon name="moon" class="in-data-[theme=dark]:hidden" /><x-admin.icon name="sun" class="hidden in-data-[theme=dark]:block" />
            </button>
            <details data-menu class="relative">
                <summary class="flex min-h-11 list-none items-center gap-2 rounded-md px-2 hover:bg-canvas">
                    @if ($user->avatar_path)
                        <img src="{{ asset($user->avatar_path) }}" alt="" class="h-7 w-7 rounded-full object-cover">
                    @else
                        <span aria-hidden="true" class="flex h-7 w-7 items-center justify-center rounded-full bg-accent-soft text-xs font-semibold text-accent">{{ Str::upper(Str::substr($user->name, 0, 1)) }}</span>
                    @endif
                    <span class="max-w-40 truncate font-medium max-sm:sr-only">{{ $user->name }}</span>
                    <x-admin.icon name="chevron" class="h-4 w-4 text-muted" />
                </summary>
                <div class="panel absolute right-0 mt-1 w-56 p-1 shadow-lg">
                    <p class="truncate border-b border-line px-3 py-2 text-xs text-muted">{{ $user->email }}<br>{{ Str::ucfirst(str_replace('_', ' ', $user->role)) }}</p>
                    <a href="{{ route('admin.profile.edit') }}" class="mt-1 flex min-h-10 items-center rounded px-3 hover:bg-canvas">Your profile</a>
                    <a href="{{ route('home') }}" target="_blank" class="flex min-h-10 items-center rounded px-3 hover:bg-canvas sm:hidden">View website</a>
                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="flex min-h-10 w-full items-center rounded px-3 hover:bg-canvas">Sign out</button>
                    </form>
                </div>
            </details>
        </header>

        <main id="main" class="w-full max-w-7xl flex-1 px-4 py-6 sm:px-6">
            <x-admin.alerts />

            @yield('content')
        </main>
    </div>

    @include('admin.search.dialog')

    <dialog data-confirm-dialog aria-labelledby="confirm-title" class="m-auto w-[calc(100%-2rem)] max-w-sm rounded-lg p-5 text-ink shadow-xl backdrop:bg-black/50">
        <h2 id="confirm-title" class="text-base font-semibold">Delete permanently?</h2>
        <p data-confirm-message class="mt-2 text-muted"></p>
        <label data-confirm-permanent hidden class="mt-4 flex min-h-11 cursor-pointer items-center gap-3 rounded-md bg-canvas px-3 py-2">
            <input type="checkbox" autocomplete="off" class="h-5 w-5 shrink-0 cursor-pointer accent-red-700">
            <span><span class="font-medium">Delete permanently.</span> <span class="text-muted">This can't be undone.</span></span>
        </label>
        <form method="dialog" class="mt-5 flex justify-end gap-2">
            <button value="cancel" class="admin-btn" autofocus>Cancel</button>
            <button value="confirm" data-confirm-action class="admin-btn admin-btn-danger">Delete</button>
        </form>
    </dialog>

    <dialog data-session-limits data-idle-minutes="{{ \App\Http\Middleware\LimitAdminSession::IDLE_MINUTES }}" data-seconds-left="{{ \App\Http\Middleware\LimitAdminSession::secondsLeft(request()) }}" data-still-here-url="{{ route('admin.still-here') }}" data-logout-url="{{ route('admin.logout') }}" data-login-url="{{ route('admin.login') }}" data-token="{{ csrf_token() }}"
            role="alertdialog" aria-labelledby="session-title" aria-describedby="session-message" class="m-auto w-[calc(100%-2rem)] max-w-sm rounded-lg p-5 text-ink shadow-xl backdrop:bg-black/50">
        <h2 id="session-title" class="text-base font-semibold"></h2>
        <p id="session-message" class="mt-2 text-muted"></p>
        <form method="dialog" class="mt-5 flex justify-end">
            <button data-session-continue class="admin-btn admin-btn-primary" autofocus></button>
        </form>
    </dialog>
</body>
</html>
