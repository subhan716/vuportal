<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="VU Sialkot Campus, Higher Education in Sialkot, University Campus, Virtual University, BS, ADP, Diploma, B.Ed Degree Programs in Sialkot, Computer Courses in Sialkot, Computer Institute, Spring 2026 Admissions">
    <meta name="keywords" content="Higher Education in Sialkot, University Campus, Virtual University, MS, BS, ADP, Diploma, B.Ed Degree Programs in Sialkot, Computer Courses in Sialkot, Computer Institute, Spring 2026 Admissions">
    <meta name="author" content="VU Sialkot">
    <title>@yield('title', 'Computer Connection Institute VU Sialkot')</title>
    <link rel="icon" href="{{ asset('images/cci-logo.jpg') }}" type="image/jpeg">

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600;700&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body id="home" class="bg-white text-[#333]">
    @include('partials.header')

    @yield('hero')

    <main>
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
