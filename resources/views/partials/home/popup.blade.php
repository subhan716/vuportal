@php($link = $popup->linkUrl())
@php($isPoster = $popup->isPoster())
@php($look = $popup->look())
{{-- On an upright screen a wide poster gets its text below it, so the popup is upright too. --}}
@php($isWidePoster = $isPoster && $popup->imageRatio() > 0.9)
<dialog data-popup="{{ $popup->id ? $popup->id.'-'.$popup->updated_at?->timestamp : 'event-'.Str::slug($popup->title) }}" @if ($isPreview) data-popup-always @endif aria-label="{{ $popup->title }}" tabindex="-1"
        class="popup on-ink {{ $isPoster ? 'popup-poster' : '' }} {{ $isWidePoster ? 'popup-poster-wide' : '' }}" style="--accent: {{ $look['accent'] }}; @if ($isPoster) --ratio: {{ $popup->imageRatio() }}; --bar: {{ $link ? '4.5rem' : '0rem' }} @endif">
    <div class="sticky top-0 z-10 flex h-0 justify-end">
        <button type="button" data-popup-close aria-label="{{ $labels->text('label_close') }}" class="mt-3 mr-3 grid h-11 w-11 shrink-0 cursor-pointer place-items-center rounded-full bg-white text-ink shadow-md transition-colors hover:bg-gold">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" aria-hidden="true" class="h-5 w-5"><path d="M5 5l14 14M19 5L5 19" /></svg>
        </button>
    </div>

    @if ($isPoster)
        <div class="popup-card">
        <x-photo :path="$popup->image_path" :alt="$popup->title" :widths="[640, 1000, 1400]" sizes="(min-width: 640px) 700px, 100vw" class="popup-poster-image block w-full" />
        @if ($link)
            <div class="flex min-h-(--bar) items-center {{ $isWidePoster ? 'max-lg:portrait:hidden' : '' }} justify-between gap-4 bg-ink px-4 py-2.5 sm:px-6">
                <p style="--step: 2" class="popup-step line-clamp-2 min-w-0 font-display text-base leading-snug font-medium text-white sm:text-lg">{{ $popup->title }}</p>
                <a href="{{ $link }}" style="--step: 3" class="popup-step popup-button btn min-h-11 shrink-0 bg-(--accent) px-5 py-2 text-ink hover:bg-white">{{ $popup->button_label }} <x-arrow /></a>
            </div>
        @endif
        @if ($isWidePoster)
            <div class="popup-art relative hidden grow flex-col justify-center overflow-hidden pt-7 text-(--accent) max-lg:portrait:flex">
                <x-admin.icon :name="$look['icon']" class="absolute -right-8 bottom-0 opacity-15" style="width: 15rem; height: 15rem" stroke-width="1" />
                <div class="relative px-5 pb-5 sm:px-8">
                    @include('partials.home.popup-title')
                </div>
                @include('partials.home.popup-details', ['hasCampuses' => false])
            </div>
        @endif
        </div>
    @else
        <div class="popup-card">
        <div class="relative flex grow flex-col justify-end overflow-hidden {{ $popup->image_path ? 'min-h-[min(44dvh,26rem)]' : '' }}">
            @if ($popup->image_path)
                <x-photo :path="$popup->image_path" alt="" :widths="[640, 1000, 1400]" sizes="(min-width: 640px) 1000px, 200vw" class="popup-photo absolute inset-0 h-full w-full object-cover" :style="'object-position: '.$popup->image_focus.'% 50%'" />
                <div aria-hidden="true" class="popup-shade absolute inset-0"></div>
            @else
                <div aria-hidden="true" class="popup-art absolute inset-0 text-(--accent)"><x-admin.icon :name="$look['icon']" class="popup-photo absolute -right-8 bottom-0 opacity-20" style="width: 15rem; height: 15rem" stroke-width="1" /></div>
            @endif
            <p style="--step: 0" class="popup-step absolute top-4 left-5 flex items-center gap-3 font-display text-base font-semibold text-white sm:top-5 sm:left-8">
                <img src="{{ asset($site->text('logo')) }}" alt="" width="44" height="44" class="h-11 w-11 rounded-full object-cover"> {{ $site->text('header_name') }}
            </p>
            <div class="relative px-5 pt-28 pb-5 sm:px-8">
                @include('partials.home.popup-title')
            </div>
        </div>
        @include('partials.home.popup-details', ['hasCampuses' => $popup->show_campuses])
        </div>
    @endif
</dialog>
