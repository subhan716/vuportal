@extends('layouts.app')

@section('title', $about->text('ceo_seo_title'))
@section('description', $about->text('ceo_seo_description'))

@section('hero')
    <x-page-hero :title="$about->text('ceo_title')" :lead="$about->text('ceo_lead')" :photo="$about->text('ceo_photo')" :alt="$about->text('ceo_photo_alt')" :focus="$about->text('ceo_photo_position').'%'" />
@endsection

@section('content')
    <x-section-nav group="about" />

    <article class="shell section-space">
        <div class="max-w-[68ch] space-y-6 text-lg leading-[1.75] justified text-prose lg:ml-[33.333%]">
            @foreach (App\Services\Highlight::paragraphs($about->paragraphs('ceo_message')) as $paragraph)
                <p @class(['font-display text-[clamp(1.375rem,1.1rem+1.2vw,1.875rem)] leading-[1.4] font-medium tracking-[-0.025em] text-ink' => $loop->first])>{{ $paragraph }}</p>
            @endforeach
        </div>
    </article>

    <section class="on-ink bg-ink text-white">
        <div class="shell grid gap-x-10 gap-y-8 py-14 lg:grid-cols-12 lg:py-20">
            <h2 data-reveal="up" class="font-display text-[clamp(1.75rem,1.4rem+1.6vw,2.75rem)] leading-tight font-medium tracking-[-0.035em] lg:col-span-4">{{ $about->text('ceo_offers_title') }}</h2>
            <ul class="border-b border-white/20 lg:col-span-8">
                @foreach ($about->lines('ceo_offers') as $offer)
                    <li class="border-t border-white/20 py-5 font-display text-xl font-medium tracking-[-0.02em] lg:text-2xl">{{ $offer }}</li>
                @endforeach
            </ul>
        </div>
    </section>

    @include('partials.page-notices')
@endsection
