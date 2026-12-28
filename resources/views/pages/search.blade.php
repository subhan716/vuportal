@extends('layouts.app')

@section('title', $labels->text('search_seo_title'))
@section('robots', 'noindex')

@php($total = $groups->flatten(1)->count())

@section('hero')
    <x-page-hero :title="$labels->text($query === '' ? 'search_title' : 'search_results_title')" :lead="$query === '' ? $labels->text('search_lead') : strtr($labels->count('results_count', $total), [':query' => $query])" />
@endsection

@section('content')
    <section class="shell pt-12 pb-20 lg:pt-16 lg:pb-28">
        <x-search-form :query="$query" />

        @if ($corrected)
            <p class="lede mt-8 text-prose">{!! strtr(e($labels->text('search_corrected')), [':query' => '<strong class="font-semibold text-ink">'.e($corrected).'</strong>']) !!}</p>
        @endif

        @if ($query !== '' && $total === 0)
            <p class="lede mt-10 max-w-[58ch] text-prose">{{ $labels->text('search_empty') }} <a href="{{ route('contact') }}" class="text-link text-vu">{{ $labels->text('search_ask') }}</a></p>
            <h2 class="mt-14 font-display text-2xl font-medium tracking-[-0.03em] text-ink">{{ $labels->text('search_popular') }}</h2>
            <ul class="mt-5 grid gap-x-10 border-b border-rule text-lg font-medium text-ink sm:grid-cols-2">
                @foreach ([
                    $labels->text('footer_admission') => route('admissions'),
                    $labels->text('menu_programs') => route('home').'#programs',
                    $labels->text('menu_facilities') => route('campus.facilities'),
                    $labels->text('menu_gallery') => route('campus.gallery'),
                ] as $label => $url)
                    <li class="border-t border-rule"><a href="{{ $url }}" class="flex min-h-14 items-center justify-between gap-4 py-2 transition-colors hover:text-vu">{{ $label }} <x-arrow /></a></li>
                @endforeach
            </ul>
        @endif

        @foreach ($groups as $group => $results)
            <section class="mt-14 grid gap-x-10 gap-y-5 lg:mt-20 lg:grid-cols-12">
                <h2 class="font-display text-2xl font-medium tracking-[-0.03em] text-ink lg:col-span-4">{{ $labels->text("results_{$group}") }}</h2>
                <ul class="border-b border-rule lg:col-span-8">
                    @foreach ($results as $result)
                        <li class="border-t border-rule">
                            <a href="{{ $result['url'] }}" @if (Str::startsWith($result['url'], 'http')) target="_blank" rel="noopener" @endif class="flex min-h-14 items-center justify-between gap-6 py-3 text-ink transition-colors hover:text-vu">
                                <span class="min-w-0">
                                    <span class="block text-lg font-medium">{{ $result['title'] }}</span>
                                    @if (filled($result['detail']) && $result['detail'] !== $result['title'])
                                        <span class="block text-base text-prose">{{ $result['detail'] }}</span>
                                    @endif
                                </span>
                                <x-arrow />
                            </a>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endforeach
    </section>

    @include('partials.page-notices')
@endsection
