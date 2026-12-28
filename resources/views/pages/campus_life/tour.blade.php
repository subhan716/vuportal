@extends('layouts.app')

@section('title', $labels->text('tour_seo_title', [':campus' => $campus['name']]))
@section('description', $labels->summary('tour_seo_description', [':campus' => $campus['name']]))

@section('hero')
    <x-page-hero :title="$campus['name']" :lead="$campus['address'].'. Campus code '.$campus['code'].'.'" />
@endsection

@section('content')
    <x-section-nav group="campus" />

    <section class="shell pt-12 lg:pt-20">
        <h2 class="heading-section text-ink">{{ $labels->text('tour_title') }}</h2>
        <div class="mt-8 aspect-video w-full bg-ink lg:mt-12">
            <iframe class="h-full w-full" src="{{ $campus['video_player'] }}" title="Virtual tour of {{ $campus['name'] }}" loading="lazy" allow="fullscreen; picture-in-picture" allowfullscreen></iframe>
        </div>
        <p class="mt-4 text-base text-vu"><a href="{{ $campus['video'] }}" target="_blank" rel="noopener" class="text-link">{{ $labels->text('tour_watch', [':site' => $campus['video_site']]) }}</a></p>
    </section>

    <section class="shell section-space grid gap-10 lg:grid-cols-12">
        <div class="lg:col-span-4">
            <h2 class="heading-section text-ink">{{ $labels->text('tour_find_title') }}</h2>
            <dl class="mt-8 border-b border-rule text-base">
                @foreach ([
                    [$labels->text('label_address'), $campus['address'], null],
                    [$labels->text('label_phone'), $campus['phones'], null],
                    [$labels->text('label_whatsapp'), $campus['whatsapp'], $campus['whatsapp_url']],
                    [$labels->text('label_email'), $contact['email'], 'mailto:'.$contact['email']],
                ] as [$label, $value, $url])
                    <div class="border-t border-rule py-4">
                        <dt class="text-[15px] text-prose">{{ $label }}</dt>
                        <dd class="mt-0.5 font-medium text-ink">
                            @if (is_array($value))
                                <x-phones :numbers="$value" link="inline-flex min-h-8 items-center transition-colors hover:text-vu hover:underline" />
                            @elseif ($url)
                                <a href="{{ $url }}" class="transition-colors hover:text-vu hover:underline">{{ $value }}</a>
                            @else
                                {{ $value }}
                            @endif
                        </dd>
                    </div>
                @endforeach
            </dl>
        </div>
        <iframe src="{{ $campus['map'] }}" title="Map of {{ $campus['name'] }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen class="aspect-square w-full bg-paper sm:aspect-[16/9] lg:col-span-7 lg:col-start-6 lg:aspect-auto lg:h-full lg:min-h-[480px]"></iframe>
    </section>

    @foreach ($otherCampuses as $other)
        <a href="{{ route('campus.tour', $other['slug']) }}" class="on-ink group block bg-ink text-white">
            <span class="shell flex items-center justify-between gap-6 py-10 lg:py-14">
                <span class="font-display text-[clamp(1.5rem,1.1rem+1.7vw,2.75rem)] leading-tight font-medium tracking-[-0.035em] transition-colors group-hover:text-gold">{{ $labels->text('tour_other', [':campus' => $other['name']]) }}</span>
                <x-arrow class="h-7 w-7 transition-transform group-hover:translate-x-2" />
            </span>
        </a>
    @endforeach

    @include('partials.page-notices')
@endsection
