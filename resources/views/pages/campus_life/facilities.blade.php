@extends('layouts.app')

@section('title', 'Campus Facilities - Computer Connection Institute VU Sialkot')

@section('hero')
    <x-page-hero title="Campus facilities" photo="images/events/orientation-fall-2022-9/14.jpg" alt="Students at long rows of workstations in the computer hall" />
@endsection

@section('content')
    <x-section-nav group="campus" />

    <section class="shell pt-14 lg:pt-24">
        <p class="max-w-[34em] font-display text-[clamp(1.375rem,1.1rem+1.2vw,2.125rem)] leading-[1.35] font-medium tracking-[-0.025em] text-pretty text-ink">Computer Connection Institute is centrally and conveniently located in Sialkot city to enable both male and female students to conveniently attend classes at any time of the day. It is carefully planned to provide excellent educational facilities to its students, faculty and staff, and above all creates an environment conducive to learning.</p>
    </section>

    <section class="shell section-space space-y-16 lg:space-y-28">
        @foreach ([
            ['Places to study', 'images/events/orientation-fall-2017-33/03.jpg', 'Students seated in a lecture hall during an orientation session', [
                'Computer labs',
                'Classrooms',
                'Lecture halls',
                'Library',
            ]],
            ['Computers and equipment', 'images/events/orientation-spring-2022-14/13.jpg', 'Students working along the walls of a large computer lab', [
                'Two campuses consisting of 360 computer systems',
                'DSL facility, 75 Mbps bandwidth',
                'Modern training equipment and facilities like projectors, plasma, etc.',
                'Dish antenna with digital tuners tuned to catch Paksat1 transmissions',
                'All systems supported by UPS (uninterrupted power supplies)',
                'Independent power generation (80, 75, 55, 50 KVA Japanese soundless diesel generators)',
            ]],
            ['Sports and food', 'images/events/sports-gala-1/29.jpg', 'Students celebrating at the Sports Gala', [
                'Indoor sports facilities',
                'Cafeterias',
            ]],
        ] as [$heading, $photo, $alt, $items])
            <div class="grid items-center gap-8 lg:grid-cols-12 lg:gap-x-10">
                <div data-reveal="up" @class(['group overflow-hidden lg:col-span-6', 'lg:order-2 lg:col-start-7' => $loop->even])>
                    <x-photo :path="$photo" :alt="$alt" :widths="[640, 1000, 1429]" sizes="(min-width: 1024px) 660px, 100vw" class="zoom aspect-[4/3] w-full object-cover" />
                </div>
                <div @class(['lg:col-span-5', 'lg:col-start-8' => $loop->odd, 'lg:order-1' => $loop->even])>
                    <h2 class="font-display text-[clamp(1.75rem,1.4rem+1.6vw,2.75rem)] leading-tight font-medium tracking-[-0.035em] text-ink">{{ $heading }}</h2>
                    <ul class="mt-6 border-b border-rule text-base text-ink">
                        @foreach ($items as $item)
                            <li class="border-t border-rule py-3.5">{{ $item }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endforeach
    </section>

    <section class="on-ink bg-ink text-white">
        <div class="shell section-space grid gap-8 lg:grid-cols-12 lg:gap-x-10">
            <h2 class="heading-section lg:col-span-5">Programs and training</h2>
            <ul class="border-t border-white/20 text-lg lg:col-span-7">
                @foreach ([
                    'Offering BS, Masters, PGD, ADP, Additional Specializations, Zero Semester',
                    'CCI short courses, i.e. IT Office, Web and Graphic Designing, Advance Hardware, Networking Plus, Peachtree, Export & Import Management',
                    'Computer Training Institute for Government Employees of Pakistan',
                    'Training of Machine Readable Passports and Data Entry Operators',
                ] as $item)
                    <li class="border-b border-white/20 py-5">{{ $item }}</li>
                @endforeach
            </ul>
        </div>
    </section>

    @include('partials.page-notices')
@endsection
