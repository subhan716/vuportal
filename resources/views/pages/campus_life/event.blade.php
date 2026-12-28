@extends('layouts.app')

@section('title', $labels->text('event_seo_title', [':event' => $event->title]))
@section('description', $labels->summary('event_seo_description', [':event' => $event->title, ':summary' => $event->summary()]))
@section('image', asset($event->coverPath() ?? 'data1/images/slider01.jpg'))

@push('markup')
    {{ $markup->breadcrumbs([$labels->text('menu_gallery') => route('campus.gallery', [], false), $event->title => route('campus.event', $event->slug, false)]) }}
@endpush

@section('hero')
    <x-page-hero :title="$event->title" :lead="$event->subtitle !== $event->title ? $event->subtitle : null" :photo="$event->coverPath()"
                 :focus="$event->cover_focus.'%'" />
@endsection

@section('content')
    <x-section-nav group="campus" :current="route('campus.gallery')" />

    @if ($event->starts_on)
        <div class="shell pt-10 lg:pt-14"><x-event-when :event="$event" :labels="$labels" class="text-lg" /></div>
    @endif

    @if ($event->description)
        <section class="shell grid gap-8 pt-14 lg:grid-cols-12 lg:gap-x-10 lg:pt-24">
            <h2 class="font-display text-[clamp(1.75rem,1.4rem+1.6vw,2.75rem)] leading-tight font-medium tracking-[-0.035em] text-ink lg:col-span-4">{{ $labels->text('event_text_title') }}</h2>
            <div class="max-w-[68ch] space-y-5 text-[1.0625rem] leading-[1.75] justified text-prose lg:col-span-8">
                @foreach (App\Services\Highlight::paragraphs(App\Services\TextLines::items($event->description)) as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </div>
        </section>
    @endif

    @if ($event->photos->isNotEmpty())
        <section class="shell section-space" data-gallery>
            <div class="flex flex-wrap items-baseline justify-between gap-4">
                <h2 class="font-display text-[clamp(1.75rem,1.4rem+1.6vw,2.75rem)] leading-tight font-medium tracking-[-0.035em] text-ink">{{ $labels->text('event_photos_title') }}</h2>
                <p class="text-base text-prose">{{ $labels->count('label_photos', $event->photos->count()) }}</p>
            </div>
            <ul class="mt-8 grid grid-flow-dense grid-cols-2 gap-2 sm:gap-3 md:grid-cols-4 lg:mt-12">
                @foreach ($event->photos as $photo)
                    <li @class(['group overflow-hidden bg-paper', 'col-span-2 row-span-2' => in_array($loop->index % 10, [0, 6], true) && $loop->remaining >= 4])>
                        <a href="{{ asset($photo->image_path) }}" data-gallery-item class="block h-full">
                            <x-photo :path="$photo->image_path" :alt="$event->title.', photo '.$loop->iteration" :widths="[640]" sizes="(min-width: 1024px) 660px, 100vw" class="zoom aspect-[3/2] h-full w-full object-cover object-[50%_20%]" />
                        </a>
                    </li>
                @endforeach
            </ul>

            <dialog data-gallery-dialog aria-label="{{ $event->title }} photographs" class="lightbox on-ink">
                <div class="flex h-full flex-col">
                    <div class="flex items-center justify-between px-4 py-2 text-base text-white md:px-8">
                        <p data-gallery-count data-text="{{ $labels->text('label_position') }}" aria-live="polite" class="tabular-nums"></p>
                        <button type="button" data-gallery-close class="min-h-11 cursor-pointer px-2 font-medium transition-colors hover:text-gold">{{ $labels->text('label_close') }}</button>
                    </div>
                    <div class="flex min-h-0 flex-1 items-center justify-center px-2 md:px-20"><img data-gallery-image alt="" class="max-h-full max-w-full object-contain"></div>
                    <div class="flex justify-center gap-4 py-3 text-white">
                        <button type="button" data-gallery-previous aria-label="Previous photo" class="flex h-12 w-12 cursor-pointer items-center justify-center transition-colors hover:text-gold"><x-arrow class="h-6 w-6 -scale-x-100" /></button>
                        <button type="button" data-gallery-next aria-label="Next photo" class="flex h-12 w-12 cursor-pointer items-center justify-center transition-colors hover:text-gold"><x-arrow class="h-6 w-6" /></button>
                    </div>
                </div>
            </dialog>
        </section>
    @endif

    @if ($moreEvents->isNotEmpty())
        <section class="border-t border-rule">
            <div class="shell py-14 lg:py-20">
                <div class="flex flex-wrap items-baseline justify-between gap-4">
                    <h2 class="font-display text-[clamp(1.75rem,1.4rem+1.6vw,2.75rem)] leading-tight font-medium tracking-[-0.035em] text-ink">{{ $labels->text('event_more_title') }}</h2>
                    <a href="{{ route('campus.gallery') }}" class="text-link text-base text-vu">{{ $labels->text('event_all_link') }}</a>
                </div>
                <ul class="mt-8 grid gap-8 sm:grid-cols-3">
                    @foreach ($moreEvents as $other)
                        <li class="group relative">
                            <div class="overflow-hidden"><x-photo :path="$other->coverPath()" alt="" :style="$other->coverPosition()" :widths="[640]" sizes="(min-width: 640px) 440px, 100vw" class="zoom aspect-[3/2] w-full object-cover" /></div>
                            <h3 class="mt-4 font-display text-xl leading-tight font-medium tracking-[-0.02em] text-ink transition-colors group-hover:text-vu"><a href="{{ route('campus.event', $other->slug) }}" class="after:absolute after:inset-0">{{ $other->title }}</a></h3>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    @include('partials.page-notices')
@endsection
