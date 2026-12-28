{{-- A plain page that needs no database, styles or scripts, so it also works when those are what failed. --}}
@php($isAdmin = request()->is('admin', 'admin/*'))
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <title>{{ $title }} | Virtual University Sialkot</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; display: flex; align-items: center; background: #0a192f; color: #dbe3ee; font: 1.125rem/1.6 Inter, system-ui, sans-serif; }
        main { width: 100%; max-width: 44rem; margin: 0 auto; padding: 3rem 1.5rem; }
        .name { margin: 0 0 2rem; font-weight: 600; color: #fff; }
        h1 { margin: 0; font-size: clamp(2rem, 6vw, 3.25rem); line-height: 1.1; letter-spacing: -0.03em; font-weight: 600; color: #fff; }
        .lead { margin: 1.25rem 0 2.25rem; max-width: 34rem; }
        .links { display: flex; flex-wrap: wrap; gap: 0.75rem; }
        a { display: inline-flex; align-items: center; min-height: 3rem; padding: 0 1.5rem; border: 1px solid #fff; color: #fff; font-size: 1rem; font-weight: 600; text-decoration: none; }
        a.main { background: #fff; color: #0a192f; }
        a:hover { text-decoration: underline; }
        a:focus-visible { outline: 3px solid #fff; outline-offset: 3px; }
    </style>
</head>
<body>
    <main>
        <p class="name">Virtual University, Sialkot{{ $isAdmin ? ' admin panel' : '' }}</p>
        <h1>{{ $title }}</h1>
        <p class="lead">{{ $lead }}</p>
        <div class="links">
            @if ($canRetry && request()->isMethodSafe())
                <a class="main" href="{{ request()->fullUrl() }}">Try again</a>
            @endif
            <a @class(['main' => ! $canRetry]) href="{{ url($isAdmin ? '/admin' : '/') }}">{{ $isAdmin ? 'Go to the dashboard' : 'Go to the homepage' }}</a>
            @unless ($isAdmin)
                <a href="{{ url('/contact') }}">Contact us</a>
            @endunless
        </div>
    </main>
</body>
</html>
