@extends('layouts.app')

@section('title', $labels->text('story_seo_title', [':graduate' => $story->name]))
@section('description', $labels->summary('story_seo_description', [':graduate' => $story->name, ':summary' => $story->excerpt()]))
@section('image', asset($story->largePhoto()))

@push('markup')
    {{ $markup->breadcrumbs([$story->name => route('success-stories.show', $story->slug, false)]) }}
@endpush

@section('hero')
    <x-page-hero :title="$story->name" :lead="$story->subtitle" :photo="$story->largePhoto()" :alt="'Portrait of '.$story->name" :focus="$story->photo_focus.'%'" focus-y="30%" />
@endsection

@section('content')
    <x-section-nav group="achievements" :current="route('home').'#stories'" />

    <article class="shell section-space">
        <div class="max-w-[68ch] space-y-6 text-lg leading-[1.75] justified text-prose lg:ml-[33.333%]">
            @foreach (App\Services\Highlight::paragraphs($story->paragraphs()) as $paragraph)
                <p @class(['font-display text-[clamp(1.375rem,1.1rem+1.2vw,1.875rem)] leading-[1.4] font-medium tracking-[-0.025em] text-ink' => $loop->first && ! $loop->last && Str::length(strip_tags($paragraph)) < 400])>{{ $paragraph }}</p>
            @endforeach
        </div>
    </article>

    @if ($otherStories->isNotEmpty())
    <section class="border-t border-rule">
        <div class="shell py-14 lg:py-20">
            <h2 class="font-display text-[clamp(1.75rem,1.4rem+1.6vw,2.75rem)] leading-tight font-medium tracking-[-0.035em] text-ink">{{ $labels->text('story_more_title') }}</h2>
            <ul class="mt-8 grid gap-8 sm:grid-cols-3">
                @foreach ($otherStories as $other)
                    <li class="group relative">
                        <div class="overflow-hidden bg-paper"><x-photo :path="$other->largePhoto()" alt="" :widths="[640]" sizes="(min-width: 640px) 440px, 100vw" class="zoom aspect-[5/4] w-full object-cover" :style="'object-position: '.$other->photo_focus.'% 20%'" /></div>
                        <h3 class="mt-4 font-display text-xl leading-tight font-medium tracking-[-0.02em] text-ink transition-colors group-hover:text-vu"><a href="{{ $other->link() }}" class="after:absolute after:inset-0">{{ $other->name }}</a></h3>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>
    @endif

    @include('partials.page-notices')
@endsection
