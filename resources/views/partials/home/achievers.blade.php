<section id="achievers" class="on-ink bg-ink text-white">
    <div class="shell section-space">
        <div data-reveal="up" class="grid gap-6 lg:grid-cols-12 lg:items-end">
            <h2 class="font-display text-[clamp(3rem,1.6rem+6.4vw,7.5rem)] leading-[0.92] font-medium tracking-[-0.055em] text-gold lg:col-span-8">{{ $content->text('medalists_title') }}</h2>
            <p class="lede text-mist lg:col-span-4">{{ App\Services\Highlight::first($content->text('medalists_text')) }}</p>
        </div>

        <ul class="mt-12 grid grid-cols-2 gap-x-4 gap-y-10 sm:gap-x-6 lg:mt-20 lg:grid-cols-4 lg:gap-y-16">
            @foreach ($medalists as $medalist)
                <li data-reveal="image" style="--i: {{ $loop->index % 4 }}" class="medalist group lg:even:translate-y-14">
                    <div class="reveal-frame relative aspect-[3/4] overflow-hidden bg-ink-soft">
                        @if ($medalist->image_path)
                            <x-photo :path="$medalist->image_path" :alt="'Portrait of '.$medalist->name" :widths="[640, 1024]" sizes="(min-width: 1024px) 620px, 100vw" class="zoom h-full w-full object-cover"
                                     :style="'object-position: '.$medalist->photo_focus.'% 50%'" />
                        @endif
                        @if ($medalist->cgpa)
                            <p class="absolute bottom-0 left-0 bg-ink py-2 pr-4 text-[15px] text-white transition-colors duration-300 group-hover:bg-gold group-hover:pl-4 group-hover:text-ink"><span class="font-display text-2xl font-medium tracking-[-0.03em] tabular-nums">{{ $medalist->cgpa }}</span> {{ $labels->text('label_cgpa') }}</p>
                        @endif
                    </div>
                    <h3 class="mt-4 font-display text-lg leading-tight font-medium tracking-[-0.02em] sm:text-[1.375rem]">{{ $medalist->name }}</h3>
                    <p class="mt-1.5 text-[15px] leading-snug text-mist">{{ Str::after($medalist->degree, 'Gold medalist in ') }}</p>
                    @if ($medalist->convocation_group)
                        <p class="mt-0.5 text-[15px] text-gold">{{ $medalist->convocation_group }}</p>
                    @endif
                </li>
            @endforeach
        </ul>
        <p class="mt-12 text-base lg:mt-28"><a href="{{ route('campus.gold-medalists') }}" class="btn border border-white/50 hover:border-gold hover:bg-gold hover:text-ink">{{ $content->text('medalists_button', [':count' => $stats['medalists']]) }} <x-arrow /></a></p>

        @if ($positionHolders->isNotEmpty())
            <div class="mt-20 grid gap-8 border-t border-white/20 pt-10 lg:mt-28 lg:grid-cols-12 lg:gap-x-10">
                <div data-reveal="up" class="lg:col-span-3">
                    <h3 class="font-display text-[clamp(1.625rem,1.3rem+1.2vw,2.25rem)] leading-tight font-medium tracking-[-0.03em]">{{ $content->text('positions_title') }}</h3>
                    <p class="mt-3 text-base text-mist justified">{{ $content->text('positions_text') }}</p>
                    <p class="mt-4 text-base"><a href="{{ route('campus.position-holders') }}" class="text-link">{{ $content->text('positions_link') }}</a></p>
                </div>
                <ul data-reveal="up" class="grid gap-x-8 gap-y-5 sm:grid-cols-2 lg:col-span-9 lg:grid-cols-3">
                    @foreach ($positionHolders as $holder)
                        <li class="flex items-center gap-4 nth-[n+7]:max-sm:hidden">
                            @if ($holder->image_path)
                                <x-photo :path="$holder->image_path" alt="" :widths="[160]" sizes="64px" class="h-16 w-16 shrink-0 object-cover" :style="'object-position: '.$holder->photo_focus.'% 50%'" />
                            @endif
                            <div>
                                <p class="text-base font-medium">{{ $holder->name }}</p>
                                <p class="text-[15px] leading-snug text-mist">{{ $holder->degree }}</p>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
</section>
