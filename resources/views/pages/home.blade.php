@extends('layouts.app')

@section('title', 'Computer Connection Institute • Virtual University Sialkot')

@section('hero')
<div id="wowslider-container1" class="relative w-full h-[380px] sm:h-[460px] md:h-[520px] mt-[72px] md:mt-[103px] overflow-hidden bg-slate-950 z-10">
    <div class="relative w-full h-full">
        @foreach ($sliders as $i => $slide)
            <div class="ws-slide absolute inset-0 transition-opacity duration-700 ease-in-out {{ $i === 0 ? 'opacity-100 z-[2]' : 'opacity-0 z-[1]' }}"
                 data-title="{{ $slide->title }}">
                <img src="{{ asset($slide->image_path) }}"
                     alt="{{ $slide->alt_text ?? $slide->title }}"
                     class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-r from-slate-950/90 via-slate-900/55 to-transparent"></div>
            </div>
        @endforeach
    </div>

    {{-- Hero Overlay Content --}}
    <div class="absolute inset-0 z-10 flex items-center">
        <div class="max-w-7xl mx-auto w-full px-6">
            <div class="max-w-2xl text-white space-y-4">
                <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-xs font-semibold uppercase tracking-wider text-sky-300">
                    Virtual University of Pakistan • Sialkot Campus (PSKT01)
                </span>
                <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold leading-tight tracking-tight">
                    World Class Education At Your Door Step
                </h1>
                <p class="text-sm sm:text-base text-slate-200 max-w-xl leading-relaxed">
                    Empowering Sialkot with HEC-recognized MS, BS, ADP, B.Ed, and professional IT &amp; Management programs across two modern campuses.
                </p>
                <div class="flex flex-wrap items-center gap-3 pt-2">
                    <a href="{{ route('campus.facilities') }}" class="px-6 py-3 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-sm shadow-lg transition hover:-translate-y-0.5">
                        Explore Campus &rarr;
                    </a>
                    <a href="{{ route('contact') }}" class="px-6 py-3 rounded-xl bg-white/10 hover:bg-white/20 backdrop-blur-md border border-white/25 text-white font-semibold text-sm transition">
                        Contact Us
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Prev / Next Arrows --}}
    <button type="button" id="ws-prev" aria-label="Previous slide"
            class="absolute left-3 sm:left-5 top-1/2 -translate-y-1/2 z-20 w-10 h-10 rounded-full bg-slate-900/50 hover:bg-[#003366] text-white border border-white/20 backdrop-blur-sm flex items-center justify-center transition cursor-pointer">
        <i class="fa fa-chevron-left text-sm"></i>
    </button>
    <button type="button" id="ws-next" aria-label="Next slide"
            class="absolute right-3 sm:right-5 top-1/2 -translate-y-1/2 z-20 w-10 h-10 rounded-full bg-slate-900/50 hover:bg-[#003366] text-white border border-white/20 backdrop-blur-sm flex items-center justify-center transition cursor-pointer">
        <i class="fa fa-chevron-right text-sm"></i>
    </button>

    {{-- Slide Caption Pill --}}
    <div class="hidden sm:block absolute bottom-6 right-8 z-10 bg-slate-900/75 backdrop-blur-md border border-white/15 text-white px-4 py-1.5 rounded-full text-xs font-medium">
        <span class="ws-title-text">{{ $sliders->first()?->title }}</span>
    </div>

    {{-- Bullets --}}
    <div class="absolute bottom-5 left-1/2 -translate-x-1/2 z-10 flex items-center gap-2 bg-black/30 backdrop-blur-sm px-3 py-1.5 rounded-full">
        @foreach ($sliders as $i => $slide)
            <a href="#" class="ws-bullet group relative w-3 h-3 rounded-full transition-all duration-300 {{ $i === 0 ? 'bg-[#38bdf8] scale-110' : 'bg-white/60 hover:bg-white' }}"
               title="{{ $slide->title }}"></a>
        @endforeach
    </div>
</div>
@endsection

@section('content')
{{-- University Key Stats Strip --}}
<section class="bg-[#0a192f] text-white py-6 px-4 border-b border-slate-800">
    <div class="max-w-7xl mx-auto grid grid-cols-2 md:grid-cols-4 gap-4 text-center">
        @foreach ([
            [$stats['campuses'], '', 'Modern Campuses', 0],
            [$stats['systems'], '+', 'Computer Systems', 100],
            [$stats['events'], '+', 'Campus Events', 200],
            [$stats['hec'], '%', 'HEC Recognized', 300],
        ] as [$target, $suffix, $label, $delay])
            <div class="reveal-on-scroll group p-3 rounded-xl border border-transparent hover:border-slate-700/80 hover:bg-slate-900/60 transition-all duration-300 hover:-translate-y-1"
                 style="transition-delay: {{ $delay }}ms;">
                <div class="text-2xl md:text-3xl font-extrabold text-[#38bdf8] group-hover:scale-110 transition-transform duration-300">
                    <span class="stat-counter" data-target="{{ $target }}" data-suffix="{{ $suffix }}">0{{ $suffix }}</span>
                </div>
                <div class="text-xs text-slate-300 uppercase tracking-wider mt-0.5">{{ $label }}</div>
            </div>
        @endforeach
    </div>
</section>

{{-- Main 2-Column Body: Curated Success Stories + Sidebar --}}
<section class="max-w-7xl mx-auto bg-white px-4 sm:px-6 py-14 flex flex-col lg:flex-row gap-8">
    <div class="w-full lg:w-[74%]">
        <div class="flex items-center justify-between border-b border-slate-200 pb-4 mb-6">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-[#0066cc]">Top Achievers</span>
                <h3 class="text-2xl md:text-3xl font-extrabold text-slate-900">Success Stories</h3>
            </div>
            <a href="{{ route('campus.gold-medalists') }}" class="text-sm font-semibold text-[#0066cc] hover:underline">View All Achievers &rarr;</a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
            @foreach ($successStories->take(6) as $story)
                <div class="reveal-on-scroll group bg-white rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 overflow-hidden">
                    <a href="{{ $story->target_url }}" class="block overflow-hidden relative">
                        <img src="{{ asset($story->image_path) }}"
                             alt="{{ $story->name }}"
                             class="w-full h-[200px] object-cover object-top transition-transform duration-500 group-hover:scale-105">
                        <span class="absolute top-3 left-3 px-2.5 py-0.5 rounded-full bg-[#0a192f]/80 backdrop-blur-sm text-amber-400 text-[10px] font-bold uppercase tracking-wider">
                            Achiever
                        </span>
                    </a>
                    <div class="p-4 text-center">
                        <a href="{{ $story->target_url }}" class="text-base font-bold text-slate-800 group-hover:text-[#0066cc] transition">
                            {{ $story->name }}
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    @include('partials.sidebar')
</section>

{{-- Curated Happenings at VUCCI --}}
<section class="bg-slate-50 py-14 px-4 border-t border-slate-200/70">
    <div class="max-w-7xl mx-auto">
        <div class="flex items-end justify-between mb-8 reveal-on-scroll">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-[#0066cc]">Campus Life &amp; Activities</span>
                <h2 class="text-2xl md:text-3xl font-extrabold text-slate-900 mt-1">Latest Happenings at VUCCI</h2>
            </div>
            <a href="{{ route('campus.gallery') }}" class="text-sm font-semibold text-[#0066cc] hover:underline hidden sm:inline">
                View All {{ $events->count() }} Events &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($events->take(6) as $event)
                <a href="{{ route('campus.event', $event->slug) }}"
                   class="reveal-on-scroll group bg-white rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 overflow-hidden flex flex-col">
                    <div class="relative h-52 overflow-hidden bg-slate-200">
                        <img src="{{ asset($event->thumbnail_path) }}"
                             alt="{{ $event->title }}"
                             class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/60 via-transparent to-transparent"></div>
                        <span class="absolute bottom-3 left-3 px-2.5 py-1 rounded-md bg-[#0066cc] text-white text-[10px] font-bold uppercase tracking-wider">
                            Campus Event
                        </span>
                    </div>
                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <h3 class="text-lg font-bold text-slate-900 group-hover:text-[#0066cc] transition">{{ $event->title }}</h3>
                            <p class="text-xs text-slate-500 mt-1 line-clamp-2">{{ $event->subtitle }}</p>
                        </div>
                        <span class="inline-flex items-center gap-1 text-xs font-bold text-[#0066cc] mt-4">
                            View Gallery <i class="fa fa-arrow-right text-[10px] transition-transform group-hover:translate-x-1"></i>
                        </span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
