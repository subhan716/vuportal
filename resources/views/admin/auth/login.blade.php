<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Sign in - Virtual University, Sialkot</title>
    <link rel="icon" href="{{ asset(app(\App\Services\PortalLayout::class)->settings()->text('logo')) }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400..700&display=swap">
    @include('admin.layouts.theme')
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body class="bg-surface">
    <div class="grid min-h-dvh lg:grid-cols-[minmax(28rem,2fr)_3fr]">
        <main class="flex flex-col px-6 py-8 sm:px-12">
            <a href="{{ route('home') }}" class="flex min-h-11 items-center gap-3 self-start font-semibold">
                <img src="{{ asset(app(\App\Services\PortalLayout::class)->settings()->text('logo')) }}" alt="" width="36" height="36" class="h-9 w-9 rounded-full object-cover">
                Virtual University, Sialkot
            </a>

            <div class="mx-auto flex w-full max-w-sm flex-1 flex-col justify-center py-12">
                <h1 class="text-2xl font-semibold tracking-tight">Sign in to the admin panel</h1>

                @if (session('success'))
                    <p role="status" class="mt-6 flex gap-2.5 rounded-md border border-emerald-300 bg-emerald-50 px-3.5 py-3 text-emerald-900"><x-admin.icon name="check" class="mt-0.5" /> {{ session('success') }}</p>
                @endif
                @if ($errors->any())
                    <p role="alert" id="login-error" class="mt-6 flex gap-2.5 rounded-md border border-red-300 bg-red-50 px-3.5 py-3 text-red-800"><x-admin.icon name="alert" class="mt-0.5" /> <span class="min-w-0 wrap-anywhere">{{ $errors->first() }}</span></p>
                @endif

                <form action="{{ route('admin.login.submit') }}" method="POST" class="mt-6 space-y-5">
                    @csrf
                    <div>
                        <label for="email" class="mb-1.5 block font-medium">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required maxlength="150" autocomplete="username" autocapitalize="none" spellcheck="false" @if (! old('email')) autofocus @endif @if ($errors->any()) aria-describedby="login-error" @endif class="admin-input">
                    </div>
                    <div>
                        <label for="password" class="mb-1.5 block font-medium">Password</label>
                        <div class="relative">
                            <input id="password" type="password" name="password" required maxlength="200" autocomplete="current-password" @if (old('email')) autofocus @endif class="admin-input pr-16">
                            <button type="button" data-password-toggle aria-controls="password" aria-pressed="false" aria-label="Show password" class="absolute inset-y-0 right-0 min-w-14 rounded-r-md px-3 font-medium text-accent">Show</button>
                        </div>
                    </div>
                    <button type="submit" class="admin-btn admin-btn-primary min-h-11 w-full">Sign in</button>
                </form>

                <p class="mt-6 text-muted">Forgot your password? Ask a super admin to set a new one.</p>
            </div>

            <a href="{{ route('home') }}" class="inline-flex min-h-11 items-center self-start text-muted hover:text-ink hover:underline">Back to the website</a>
        </main>
        <div class="relative overflow-hidden bg-tip max-lg:hidden">
            <x-photo path="images/events/orientation-fall-2017-33/04.jpg" alt="" :widths="[960, 1600]" sizes="60vw" eager class="absolute inset-0 h-full w-full object-cover object-[45%_50%]" />
        </div>
    </div>
</body>
</html>
