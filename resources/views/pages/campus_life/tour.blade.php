@extends('layouts.app')

@section('title', $campus['name'].' Virtual Tour - Computer Connection Institute VU Sialkot')

@section('hero')
    <x-page-hero :title="$campus['name']" :lead="$campus['address'].'. Campus code '.$campus['code'].'.'" />
@endsection

@section('content')
    <x-section-nav group="campus" />

    <section class="shell pt-12 lg:pt-20">
        <h2 class="heading-section text-ink">Virtual tour</h2>
        <div class="mt-8 aspect-video w-full bg-ink lg:mt-12">
            <iframe class="h-full w-full" src="https://player.vimeo.com/video/{{ $campus['video'] }}" title="Virtual tour of {{ $campus['name'] }}" loading="lazy" allow="fullscreen; picture-in-picture" allowfullscreen></iframe>
        </div>
        <p class="mt-4 text-base text-vu"><a href="https://vimeo.com/{{ $campus['video'] }}" target="_blank" rel="noopener" class="text-link">Watch on Vimeo</a></p>
    </section>

    <section class="shell section-space grid gap-10 lg:grid-cols-12">
        <div class="lg:col-span-4">
            <h2 class="heading-section text-ink">Find us</h2>
            <dl class="mt-8 border-b border-rule text-base">
                @foreach ([
                    ['Address', $campus['address'], null],
                    ['Phone', $campus['phone'], 'tel:'.$campus['tel']],
                    ['WhatsApp', $campus['whatsapp'], 'https://wa.me/92'.ltrim(str_replace(' ', '', $campus['whatsapp']), '0')],
                    ['Email', $contact['email'], 'mailto:'.$contact['email']],
                ] as [$label, $value, $url])
                    <div class="border-t border-rule py-4">
                        <dt class="text-[15px] text-prose">{{ $label }}</dt>
                        <dd class="mt-0.5 font-medium text-ink">
                            @if ($url)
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
                <span class="font-display text-[clamp(1.5rem,1.1rem+1.7vw,2.75rem)] leading-tight font-medium tracking-[-0.035em] transition-colors group-hover:text-gold">Tour the {{ $other['name'] }}</span>
                <x-arrow class="h-7 w-7 transition-transform group-hover:translate-x-2" />
            </span>
        </a>
    @endforeach

    @include('partials.page-notices')
@endsection
