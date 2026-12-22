<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="VU Sialkot Campus, Higher Education in Sialkot, University Campus, Virtual University, BS, ADP, Diploma, B.Ed Degree Programs in Sialkot, Computer Courses in Sialkot, Computer Institute, Admissions">
    <meta name="keywords" content="Higher Education in Sialkot, University Campus, Virtual University, MS, BS, ADP, Diploma, B.Ed Degree Programs in Sialkot, Computer Courses in Sialkot, Computer Institute, Admissions">
    <meta name="author" content="VU Sialkot">
    <title>@yield('title', 'Computer Connection Institute VU Sialkot')</title>
    <link rel="icon" href="{{ asset('images/cci-logo.jpg') }}" type="image/jpeg">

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

    <script type="application/ld+json">
    {!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'CollegeOrUniversity',
        'name' => 'Computer Connection Institute',
        'alternateName' => 'VU Sialkot',
        'url' => 'https://www.cci.edu.pk',
        'logo' => asset('images/cci-logo.jpg'),
        'contactPoint' => [
            ['@type' => 'ContactPoint', 'telephone' => '0524598909', 'contactType' => 'customer service', 'areaServed' => 'PK', 'availableLanguage' => ['en', 'Urdu']],
            ['@type' => 'ContactPoint', 'telephone' => '0523258907', 'contactType' => 'customer service', 'areaServed' => 'PK', 'availableLanguage' => ['en', 'Urdu']],
            ['@type' => 'ContactPoint', 'telephone' => '03452882759', 'contactType' => 'customer service', 'areaServed' => 'PK', 'availableLanguage' => ['en', 'Urdu']],
        ],
        'sameAs' => [
            'https://www.facebook.com/pskt01',
            'https://www.instagram.com/vusialkotofficial/',
            'https://www.youtube.com/channel/UCkHrpq6IziMS05-387AvzDA',
            'https://www.linkedin.com/company/pskt01',
            'https://www.pinterest.com/vusialkotofficial/',
            'https://www.cci.edu.pk',
            'https://twitter.com/pskt01',
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
    </script>

    @stack('scripts')
</body>
</html>
