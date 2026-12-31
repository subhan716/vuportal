@extends('layouts.app')

@section('title', $content->text('facilities_seo_title'))
@section('description', $content->text('facilities_seo_description'))

@section('hero')
    <x-page-hero :title="$content->text('title')" :photo="$content->text('top_photo')" :alt="$content->text('top_photo_alt')" :focus="$content->text('top_photo_position').'%'" />
@endsection

@section('content')
    <x-section-nav group="campus" />

    <section class="shell pt-14 lg:pt-24">
        <p class="max-w-[34em] font-display text-[clamp(1.375rem,1.1rem+1.2vw,2.125rem)] leading-[1.35] font-medium tracking-[-0.025em] text-ink justified">{{ App\Services\Highlight::institute($content->text('intro')) }}</p>
    </section>

    <section class="shell section-space space-y-16 lg:space-y-28">
        @foreach (['study', 'equipment', 'sports'] as $part)
            <div class="grid items-center gap-8 lg:grid-cols-12 lg:gap-x-10">
                <div data-reveal="up" @class(['group overflow-hidden lg:col-span-6', 'lg:order-2 lg:col-start-7' => $loop->even])>
                    <x-photo :path="$content->text($part.'_photo')" :alt="$content->text($part.'_photo_alt')" :style="$content->position($part.'_photo_position')" :widths="[640, 1000, 1429]" sizes="(min-width: 1024px) 660px, 100vw" class="zoom aspect-[4/3] w-full object-cover" />
                </div>
                <div @class(['lg:col-span-5', 'lg:col-start-8' => $loop->odd, 'lg:order-1' => $loop->even])>
                    <h2 class="font-display text-[clamp(1.75rem,1.4rem+1.6vw,2.75rem)] leading-tight font-medium tracking-[-0.035em] text-ink">{{ $content->text($part.'_title') }}</h2>
                    <ul class="mt-6 border-b border-rule text-base text-ink">
                        @foreach (App\Services\TextLines::items($content->text($part.'_items', [':computers' => $site->text('computer_count')])) as $item)
                            <li class="border-t border-rule py-3.5">{{ $item }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endforeach
    </section>

    <section class="on-ink bg-ink text-white">
        <div class="shell section-space grid gap-8 lg:grid-cols-12 lg:gap-x-10">
            <h2 class="heading-section lg:col-span-5">{{ $content->text('training_title') }}</h2>
            <ul class="border-t border-white/20 text-lg lg:col-span-7">
                @foreach ($content->lines('training_items') as $item)
                    <li class="border-b border-white/20 py-5">{{ $item }}</li>
                @endforeach
            </ul>
        </div>
    </section>

    @include('partials.page-notices')
@endsection
