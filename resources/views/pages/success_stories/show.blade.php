@extends('layouts.app')

@section('title', $story['name'].' - Success Story - CCI VU Sialkot')

@section('hero')
    <x-page-hero :title="$story['name']" :lead="$story['subtitle']" :photo="$story['photo']" :alt="'Portrait of '.$story['name']" :focus="$story['focus']" focus-y="30%" />
@endsection

@section('content')
    <x-section-nav group="achievements" :current="route('home').'#stories'" />

    <article class="shell section-space">
        <div class="max-w-[68ch] space-y-6 text-lg leading-[1.75] text-prose lg:ml-[33.333%]">
            @foreach ($story['paragraphs'] as $paragraph)
                <p @class(['font-display text-[clamp(1.375rem,1.1rem+1.2vw,1.875rem)] leading-[1.4] font-medium tracking-[-0.025em] text-ink' => $loop->first && ! $loop->last && Str::length($paragraph) < 400])>{{ $paragraph }}</p>
            @endforeach
        </div>
    </article>

    <section class="border-t border-rule">
        <div class="shell py-14 lg:py-20">
            <h2 class="font-display text-[clamp(1.75rem,1.4rem+1.6vw,2.75rem)] leading-tight font-medium tracking-[-0.035em] text-ink">More graduate stories</h2>
            <ul class="mt-8 grid gap-8 sm:grid-cols-3">
                @foreach (collect($allStories)->except($slug) as $otherSlug => $other)
                    <li class="group relative">
                        <div class="overflow-hidden bg-paper"><x-photo :path="$other['photo']" alt="" :widths="[640]" sizes="(min-width: 640px) 440px, 100vw" class="zoom aspect-[5/4] w-full object-cover" :style="'object-position: '.$other['focus'].' 20%'" /></div>
                        <h3 class="mt-4 font-display text-xl leading-tight font-medium tracking-[-0.02em] text-ink transition-colors group-hover:text-vu"><a href="{{ route('success-stories.show', $otherSlug) }}" class="after:absolute after:inset-0">{{ $other['name'] }}</a></h3>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    @include('partials.page-notices')
@endsection
