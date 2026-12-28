<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('description', 'Computer Connection Institute (CCI), the Virtual University of Pakistan campus in Sialkot. MS, BS, associate degrees, diplomas, B.Ed. and computer courses.')">
    <title>@yield('title', 'Virtual University Sialkot | Computer Connection Institute (CCI)')</title>
    @hasSection('robots')
        <meta name="robots" content="@yield('robots')">
    @else
        <link rel="canonical" href="{{ $canonical }}">
    @endif
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ App\Services\SearchMarkup::SITE_NAME }}">
    <meta property="og:title" content="@yield('title')">
    <meta property="og:description" content="@yield('description')">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:image" content="@yield('image', asset('data1/images/slider01.jpg'))">
    <meta name="twitter:card" content="summary_large_image">
    @if ($site->text('google_verification') !== '')
        <meta name="google-site-verification" content="{{ $site->text('google_verification') }}">
    @endif
    <link rel="icon" href="{{ asset($site->text('logo')) }}">

    <script>document.documentElement.classList.add('js')</script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400..700&family=Manrope:wght@400..700&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body id="home" class="bg-white text-[#333]">
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[10001] focus:bg-white focus:px-4 focus:py-3 focus:font-semibold focus:text-ink">Skip to main content</a>
    @include('partials.header')

    @yield('hero')

    <main id="main" tabindex="-1" class="outline-none">
        @yield('content')
    </main>

    @include('partials.footer')

    {{ $markup->organization() }}
    @if (request()->routeIs('home'))
        {{ $markup->website() }}
    @endif
    @stack('markup')

    @stack('scripts')
</body>
</html>
