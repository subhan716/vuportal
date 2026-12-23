@php
    $user = auth()->user();
    $newInquiries = $user->hasRole('inquiry_officer') ? \App\Models\ContactInquiry::where('status', 'new')->count() : 0;
    $navigation = [
        [null, true, [
            ['Dashboard', 'dashboard', 'admin.dashboard', 'admin.dashboard'],
        ]],
        ['Messages', $user->hasRole('inquiry_officer'), [
            ['Inquiries', 'inbox', 'admin.inquiries.index', 'admin.inquiries.*'],
        ]],
        ['Content', $user->hasRole('content_manager'), [
            ['Homepage', 'home', 'admin.pages.edit', ['admin.pages.*', 'admin.sliders.*'], 'home'],
            ['Admissions page', 'file', 'admin.pages.edit', 'admin.pages.*', 'admissions'],
            ['About pages', 'info', 'admin.pages.edit', 'admin.pages.*', 'about'],
            ['Facilities page', 'building', 'admin.pages.edit', 'admin.pages.*', 'facilities'],
            ['Other pages', 'pages', 'admin.pages.edit', 'admin.pages.*', 'other'],
            ['Degree programs', 'graduation', 'admin.degree-faculties.index', ['admin.degree-faculties.*', 'admin.degree-levels.*']],
            ['Important dates', 'calendar', 'admin.important-dates.index', 'admin.important-dates.*'],
            ['Events', 'camera', 'admin.events.index', 'admin.events.*'],
            ['Courses', 'book', 'admin.courses.index', 'admin.courses.*'],
        ]],
        ['People', $user->hasRole('content_manager'), [
            ['Achievers', 'award', 'admin.achievers.index', 'admin.achievers.*'],
            ['Success stories', 'quote', 'admin.success-stories.index', 'admin.success-stories.*'],
            ['Faculty and staff', 'users', 'admin.faculty.index', 'admin.faculty.*'],
        ]],
        ['System', $user->role === 'super_admin', [
            ['Site settings', 'settings', 'admin.pages.edit', 'admin.pages.*', 'settings'],
            ['Admin users', 'shield', 'admin.users.index', 'admin.users.*'],
            ['Activity log', 'history', 'admin.activity-logs.index', 'admin.activity-logs.*'],
        ]],
    ];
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
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body>
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:bg-white focus:px-3 focus:py-2">Skip to content</a>

    <div data-sidebar-backdrop hidden class="fixed inset-0 z-30 bg-ink/40 lg:hidden"></div>
    <aside id="admin-sidebar" class="admin-sidebar fixed inset-y-0 left-0 z-40 flex w-64 flex-col lg:w-60">
        <div class="flex h-14 shrink-0 items-center justify-between gap-2 border-b border-line pr-2 pl-4">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 font-semibold">
                <img src="{{ asset(app(\App\Services\PortalLayout::class)->settings()->text('logo')) }}" alt="" width="28" height="28" class="h-7 w-7 rounded-full object-cover">
                VU Sialkot
            </a>
            <button type="button" data-sidebar-close aria-label="Close menu" class="flex h-11 w-11 items-center justify-center text-muted lg:hidden"><x-admin.icon name="close" /></button>
        </div>

        <nav aria-label="Admin" class="no-scrollbar flex-1 overflow-y-auto overscroll-contain px-3 py-4">
            @foreach ($navigation as [$heading, $visible, $links])
                @continue(! $visible)
                <div class="mb-5">
                    @if ($heading)
                        <h2 class="mb-1 px-2.5 text-xs font-medium text-muted">{{ $heading }}</h2>
                    @endif
                    <ul class="space-y-0.5">
                        @foreach ($links as $link)
                            @php([$label, $icon, $route, $pattern] = $link)
                            <li>
                                <a href="{{ route($route, $link[4] ?? []) }}" class="side-link" @if (request()->routeIs($pattern) && in_array(request()->route('page'), [null, $link[4] ?? null], true)) aria-current="page" @endif>
                                    <x-admin.icon :name="$icon" /> {{ $label }}
                                    @if ($route === 'admin.inquiries.index')
                                        <span data-inquiry-badge data-check-url="{{ route('admin.inquiries.check', ['after' => (int) \App\Models\ContactInquiry::max('id')]) }}" @if ($newInquiries === 0) hidden @endif class="ml-auto rounded-full bg-accent px-2 text-xs leading-5 font-semibold text-white tabular-nums"><span data-count>{{ $newInquiries }}</span><span class="sr-only"> new</span></span>
                                    @endif
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </nav>
    </aside>

    <div class="flex min-h-screen flex-col lg:pl-60">
        <header class="sticky top-0 z-20 flex h-14 items-center gap-2 border-b border-line bg-white px-3 sm:px-6">
            <button type="button" data-sidebar-open aria-label="Open menu" aria-controls="admin-sidebar" aria-expanded="false" class="flex h-11 w-11 shrink-0 items-center justify-center lg:hidden"><x-admin.icon name="menu" /></button>
            <h1 class="min-w-0 flex-1 truncate text-base font-semibold">@yield('page-title', 'Dashboard')</h1>


            <a href="{{ route('home') }}" target="_blank" class="admin-btn border-transparent text-muted max-sm:hidden">View website <x-admin.icon name="external" class="h-4 w-4" /></a>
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
            @if (session('success'))
                <p role="status" class="panel mb-5 flex items-center gap-2 border-emerald-300 bg-emerald-50 px-4 py-3 text-emerald-900"><x-admin.icon name="check" /> {{ session('success') }}</p>
            @endif

            @yield('content')
        </main>
    </div>

    <dialog data-confirm-dialog aria-labelledby="confirm-title" class="m-auto w-[calc(100%-2rem)] max-w-sm rounded-lg p-5 text-ink shadow-xl backdrop:bg-ink/40">
        <h2 id="confirm-title" class="text-base font-semibold">Delete permanently?</h2>
        <p data-confirm-message class="mt-2 text-muted"></p>
        <form method="dialog" class="mt-5 flex justify-end gap-2">
            <button value="cancel" class="admin-btn" autofocus>Cancel</button>
            <button value="confirm" data-confirm-action class="admin-btn admin-btn-danger">Delete</button>
        </form>
    </dialog>
</body>
</html>
