<section class="on-ink relative isolate flex flex-col bg-ink text-white lg:block lg:h-[max(620px,min(100svh,800px),36vw)]" data-slider aria-roledescription="carousel" aria-label="Campus photographs">
    <div class="relative h-[52svh] min-h-[340px] overflow-hidden lg:absolute lg:inset-0 lg:h-auto">
        <div class="hero-parallax absolute inset-0">
            @foreach ($slides as $slide)
                @php($srcset = \App\Services\ResponsiveImage::srcset($slide->image_path, [960, 1600]))
                <div class="slide" data-active="{{ $loop->first ? 'true' : 'false' }}" data-caption="{{ $slide->title }}" aria-hidden="{{ $loop->first ? 'false' : 'true' }}"
                     style="--wide: {{ $slide->focus_wide }}%; --narrow: {{ $slide->focus_narrow }}%">
                    <img alt="{{ $slide->alt_text ?: $slide->title }}" decoding="async" sizes="(min-width: 1024px) 1600px, 150vw"
                         @if ($loop->first) src="{{ asset($slide->image_path) }}" srcset="{{ $srcset }}" fetchpriority="high" @else data-src="{{ asset($slide->image_path) }}" data-srcset="{{ $srcset }}" @endif>
                </div>
            @endforeach
        </div>
        <div class="absolute inset-0 bg-[linear-gradient(to_bottom,rgb(10_25_47/0.72),transparent_38%,transparent_70%,var(--color-ink))] lg:bg-[linear-gradient(to_bottom,rgb(10_25_47/0.72),transparent_30%),linear-gradient(to_top,rgb(10_25_47/0.97)_12%,rgb(10_25_47/0.8)_42%,transparent_68%)]"></div>
    </div>

    <div class="shell relative flex flex-col justify-end pb-6 lg:h-full lg:pb-8">
        <h1 class="rise max-w-[26ch] font-display text-[clamp(2.625rem,2rem+2.6vw,4.75rem)] leading-none font-medium tracking-[-0.045em] text-balance">
            <span class="mb-3 block font-sans text-base leading-snug font-medium tracking-normal text-white sm:text-lg lg:mb-4">{{ $content->text('hero_name') }}</span>
            {{ $content->text('hero_title') }}
        </h1>
        <div class="mt-5 grid gap-7 lg:mt-6 lg:grid-cols-12 lg:items-end">
            <p class="rise lede max-w-[60ch] text-slate-200 lg:col-span-6" style="--i: 1">
                {{ App\Services\Highlight::first($content->text('hero_intro')) }}
            </p>
            <div class="rise flex flex-wrap gap-3 lg:col-span-6 lg:justify-end" style="--i: 2">
                <a href="#programs" class="btn bg-white text-ink hover:bg-gold">{{ $content->text('hero_programs_button') }} <x-arrow /></a>
                <a href="#campus-life" class="btn border border-white/50 hover:border-white hover:bg-white/10">{{ $content->text('hero_campus_button') }}</a>
            </div>
        </div>

        <div class="rise mt-8 flex flex-wrap items-center gap-x-6 gap-y-1 border-t border-white/25 pt-3 lg:mt-9" data-slide-controls style="--i: 3">
            <p class="w-full text-[15px] text-slate-200 sm:w-64" data-slide-caption>{{ $slides->first()?->title }}</p>
            @if ($slides->count() > 1)
                <div class="flex flex-1 gap-2">
                    @foreach ($slides as $slide)
                        <button type="button" class="slide-tab" aria-label="Show photo {{ $loop->iteration }}: {{ $slide->title }}" aria-current="{{ $loop->first ? 'true' : 'false' }}"></button>
                    @endforeach
                </div>
                <div class="flex">
                    <button type="button" data-slide-previous aria-label="Previous photo" class="flex h-11 w-11 cursor-pointer items-center justify-center transition-colors hover:text-gold"><x-arrow class="-scale-x-100" /></button>
                    <button type="button" data-slide-pause aria-label="Pause slideshow" class="h-11 w-11 cursor-pointer text-sm transition-colors hover:text-gold"><i class="fa fa-pause" aria-hidden="true"></i></button>
                    <button type="button" data-slide-next aria-label="Next photo" class="flex h-11 w-11 cursor-pointer items-center justify-center transition-colors hover:text-gold"><x-arrow /></button>
                </div>
            @endif
            <a href="#about" aria-label="Scroll to introduction" class="scroll-cue relative ml-2 hidden h-11 w-6 overflow-hidden lg:block"><span class="absolute inset-y-0 left-1/2 w-px bg-white"></span></a>
        </div>
    </div>
</section>
