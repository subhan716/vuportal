@extends('layouts.app')

@section('title', 'Page Not Found (404) - CCI VU Sialkot')

@section('hero')
    <x-page-hero title="Page not found" lead="The page may have been moved or removed, or the address might be incorrect." />
@endsection

@section('content')
    <section class="shell pt-12 pb-20 lg:pt-16 lg:pb-28">
        <h2 class="font-display text-2xl font-medium tracking-[-0.03em] text-ink">Search the site</h2>
        <x-search-form class="mt-5" />

        <h2 class="mt-14 font-display text-2xl font-medium tracking-[-0.03em] text-ink">Or go to</h2>
        <ul class="mt-5 grid gap-x-10 border-b border-rule text-lg font-medium text-ink sm:grid-cols-2">
            @foreach ([
                'Home' => route('home'),
                'Programs' => route('home').'#programs',
                'Events and gallery' => route('campus.gallery'),
                'Contact' => route('contact'),
            ] as $label => $url)
                <li class="border-t border-rule"><a href="{{ $url }}" class="flex min-h-14 items-center justify-between gap-4 py-2 transition-colors hover:text-vu">{{ $label }} <x-arrow /></a></li>
            @endforeach
        </ul>
    </section>
@endsection
