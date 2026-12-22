<section id="about" class="bg-paper">
    <div class="shell section-space">
        <div class="grid gap-y-10 lg:grid-cols-12 lg:gap-x-10">
            <h2 data-reveal="up" class="font-display text-[clamp(1.875rem,1.2rem+2.7vw,3.5rem)] leading-[1.1] font-medium tracking-[-0.035em] text-ink text-pretty lg:col-span-10">
                Virtual University teaches online. CCI gives its students in Sialkot a place to study, with lecture halls, computer labs and a library across two campuses.
            </h2>

            <figure data-reveal="image" class="group lg:col-span-7 lg:mt-10">
                <div class="reveal-frame overflow-hidden">
                    <x-photo path="images/events/orientation-fall-2017-33/12.jpg" alt="Students working at a long row of computers in a campus lab" :widths="[640, 1000, 1600]"
                             sizes="(min-width: 1024px) 760px, 100vw" class="zoom aspect-[4/3] w-full object-cover" />
                </div>
                <figcaption class="mt-3 text-sm text-prose">Computer lab, Orientation Fall 2017</figcaption>
            </figure>

            <div class="lg:col-span-4 lg:col-start-9 lg:mt-10 lg:self-end">
                <p data-reveal="up" class="lede text-prose">Every computer system runs on backup power, with generators on site. Students also have indoor sports and cafeterias.</p>
                <ul data-reveal="up" class="mt-8 border-t border-rule text-base font-medium text-ink">
                    @foreach ([
                        ['See all facilities', route('campus.facilities')],
                        ['Tour Railway Road', route('campus.tour', 'railway-road')],
                        ['Tour Shahabpura', route('campus.tour', 'shahabpura')],
                        ['Meet the faculty and staff', route('campus.faculty')],
                    ] as [$label, $url])
                        <li class="border-b border-rule"><a href="{{ $url }}" class="flex min-h-14 items-center justify-between gap-4 transition-colors hover:text-vu">{{ $label }} <x-arrow /></a></li>
                    @endforeach
                </ul>
            </div>
        </div>

        <dl class="mt-20 grid grid-cols-2 gap-x-6 gap-y-12 lg:mt-28 lg:grid-cols-4">
            @foreach ([
                ['Campuses in Sialkot', $stats['campuses']],
                ['Computer systems', $stats['systems']],
                ['University gold medalists', $stats['medalists']],
                ['Campus events on record', $stats['events']],
            ] as [$label, $value])
                <div data-reveal="up" style="--i: {{ $loop->index }}" class="flex flex-col-reverse justify-end border-l border-gold pl-5 lg:pl-7">
                    <dt class="mt-3 text-base text-prose">{{ $label }}</dt>
                    <dd class="font-display text-[clamp(3.5rem,2rem+6vw,7rem)] leading-[0.85] font-medium tracking-[-0.055em] text-ink tabular-nums" data-count="{{ $value }}">{{ $value }}</dd>
                </div>
            @endforeach
        </dl>
    </div>
</section>
