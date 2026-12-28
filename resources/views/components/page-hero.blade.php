@props(['title', 'lead' => null, 'photo' => null, 'alt' => '', 'focus' => '50%', 'focusY' => '50%'])

<section class="on-ink mt-[72px] bg-ink text-white md:mt-[103px]">
    <div @class(['grid', 'lg:grid-cols-2' => $photo])>
        <div @class([
            'flex flex-col justify-end px-5 py-12 md:px-10 lg:py-16 lg:pl-[max(2.5rem,calc((100vw-1320px)/2))]',
            'lg:min-h-[420px] lg:pr-16' => $photo,
            'lg:min-h-[300px]' => ! $photo,
        ])>
            <h1 class="rise font-display text-[clamp(2.25rem,1.6rem+2.7vw,4.25rem)] leading-[1.02] font-medium tracking-[-0.04em] text-balance">{{ $title }}</h1>
            @if ($lead)
                <p class="rise lede mt-5 max-w-[58ch] wrap-anywhere text-mist" style="--i: 1">{{ App\Services\Highlight::first($lead) }}</p>
            @endif
            {{ $slot }}
        </div>
        @if ($photo)
            <div class="relative aspect-[3/2] overflow-hidden lg:aspect-auto">
                <x-photo :path="$photo" :alt="$alt" :widths="[640, 1000, 1429]" sizes="(min-width: 1024px) 50vw, 100vw" eager class="absolute inset-0 h-full w-full object-cover" :style="'object-position: '.$focus.' '.$focusY" />
            </div>
        @endif
    </div>
</section>
