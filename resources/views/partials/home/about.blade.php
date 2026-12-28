<section id="about" class="bg-paper">
    <div class="shell section-space">
        <div class="grid gap-y-10 lg:grid-cols-12 lg:gap-x-10">
            <h2 data-reveal="up" class="font-display text-[clamp(1.875rem,1.2rem+2.7vw,3.5rem)] leading-[1.1] font-medium tracking-[-0.035em] text-ink justified lg:col-span-10">
                {{ App\Services\Highlight::first($content->text('about_statement')) }}
            </h2>

            <figure data-reveal="image" class="group lg:col-span-7 lg:mt-10">
                <div class="reveal-frame overflow-hidden">
                    <x-photo :path="$content->text('about_photo')" :alt="$content->text('about_photo_alt')" :style="$content->position('about_photo_position')" :widths="[640, 1000, 1600]"
                             sizes="(min-width: 1024px) 760px, 100vw" class="zoom aspect-[4/3] w-full object-cover" />
                </div>
                <figcaption class="mt-3 text-sm text-prose">{{ $content->text('about_photo_caption') }}</figcaption>
            </figure>

            <div class="lg:col-span-4 lg:col-start-9 lg:mt-10 lg:self-end">
                <p data-reveal="up" class="lede text-prose">{{ $content->text('about_text') }}</p>
                <ul data-reveal="up" class="mt-8 border-t border-rule text-base font-medium text-ink">
                    @foreach ([
                        [$content->text('about_facilities_link'), route('campus.facilities')],
                        [$content->text('about_railway_link'), route('campus.tour', 'railway-road')],
                        [$content->text('about_shahabpura_link'), route('campus.tour', 'shahabpura')],
                        [$content->text('about_faculty_link'), route('campus.faculty')],
                    ] as [$label, $url])
                        <li class="border-b border-rule"><a href="{{ $url }}" class="flex min-h-14 items-center justify-between gap-4 transition-colors hover:text-vu">{{ $label }} <x-arrow /></a></li>
                    @endforeach
                </ul>
            </div>
        </div>

        <dl class="mt-20 grid grid-cols-2 gap-x-6 gap-y-12 lg:mt-28 lg:grid-cols-4">
            @foreach ([
                [$content->text('stat_campuses_label'), $stats['campuses']],
                [$content->text('stat_systems_label'), $stats['systems']],
                [$content->text('stat_medalists_label'), $stats['medalists']],
                [$content->text('stat_events_label'), $stats['events']],
            ] as [$label, $value])
                <div data-reveal="up" style="--i: {{ $loop->index }}" class="flex flex-col-reverse justify-end border-l border-gold pl-5 lg:pl-7">
                    <dt class="mt-3 text-base text-prose">{{ $label }}</dt>
                    <dd class="font-display text-[clamp(3.5rem,2rem+6vw,7rem)] leading-[0.85] font-medium tracking-[-0.055em] text-ink tabular-nums" data-count="{{ $value }}">{{ $value }}</dd>
                </div>
            @endforeach
        </dl>
    </div>
</section>
