@extends('layouts.app')

@section('title', 'Search Results - Computer Connection Institute VU Sialkot')

@php($total = $groups->flatten(1)->count())

@section('hero')
    <x-page-hero :title="$query === '' ? 'Search' : 'Search results'" :lead="$query === '' ? 'Find programs, courses, people, events and pages.' : $total.' '.Str::plural('result', $total).' for “'.$query.'”'" />
@endsection

@section('content')
    <section class="shell pt-12 pb-20 lg:pt-16 lg:pb-28">
        <x-search-form :query="$query" />

        @if ($query !== '' && $total === 0)
            <p class="lede mt-10 max-w-[58ch] text-prose">Nothing matched your search. Check the spelling or try a shorter word, or <a href="{{ route('contact') }}" class="text-link text-vu">ask us a question</a>.</p>
        @endif

        @foreach ($groups as $heading => $results)
            <section class="mt-14 grid gap-x-10 gap-y-5 lg:mt-20 lg:grid-cols-12">
                <h2 class="font-display text-2xl font-medium tracking-[-0.03em] text-ink lg:col-span-4">{{ $heading }}</h2>
                <ul class="border-b border-rule lg:col-span-8">
                    @foreach ($results as $result)
                        <li class="border-t border-rule">
                            <a href="{{ $result['url'] }}" class="flex min-h-14 items-center justify-between gap-6 py-3 text-ink transition-colors hover:text-vu">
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
