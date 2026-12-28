@extends('layouts.app')

@section('title', $labels->text('missing_seo_title'))
@section('robots', 'noindex')

@section('hero')
    <x-page-hero :title="$labels->text('missing_title')" :lead="$labels->text('missing_lead')" />
@endsection

@section('content')
    <section class="shell pt-12 pb-20 lg:pt-16 lg:pb-28">
        <h2 class="font-display text-2xl font-medium tracking-[-0.03em] text-ink">{{ $labels->text('missing_search_title') }}</h2>
        <x-search-form class="mt-5" />

        <h2 class="mt-14 font-display text-2xl font-medium tracking-[-0.03em] text-ink">{{ $labels->text('missing_links_title') }}</h2>
        <ul class="mt-5 grid gap-x-10 border-b border-rule text-lg font-medium text-ink sm:grid-cols-2">
            @foreach ([
                $labels->text('missing_home_link') => route('home'),
                $labels->text('menu_programs') => route('home').'#programs',
                $labels->text('menu_gallery') => route('campus.gallery'),
                $labels->text('menu_contact') => route('contact'),
            ] as $label => $url)
                <li class="border-t border-rule"><a href="{{ $url }}" class="flex min-h-14 items-center justify-between gap-4 py-2 transition-colors hover:text-vu">{{ $label }} <x-arrow /></a></li>
            @endforeach
        </ul>
    </section>
@endsection
