@extends('layouts.app')

@section('title', 'Search Results - Computer Connection Institute VU Sialkot')

@section('hero')
<div class="bg-gradient-to-r from-[#0a192f] via-[#003366] to-[#004b8d] text-white mt-[72px] md:mt-[103px] py-10 px-4 border-b border-slate-800">
    <div class="max-w-7xl mx-auto">
        <span class="text-xs text-sky-300 font-semibold uppercase tracking-wider">Site Search</span>
        <h1 class="text-2xl sm:text-3xl md:text-4xl font-extrabold tracking-tight mt-1">
            Search Results @if($query !== '') for "{{ $query }}" @endif
        </h1>
    </div>
</div>
@endsection

@section('content')
<section class="max-w-7xl mx-auto bg-white px-4 sm:px-6 py-10 flex flex-col lg:flex-row gap-8">
    <div class="w-full lg:w-[70%]">
        <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
            @if ($query === '')
                <p class="text-sm text-slate-600">Enter a keyword in the navbar search bar to search courses, events, achievers, and success stories.</p>
            @elseif ($events->isEmpty() && $stories->isEmpty() && $courses->isEmpty() && $achievers->isEmpty())
                <p class="text-sm text-slate-600">No results found for <strong>{{ $query }}</strong>.</p>
            @else
                @if ($courses->isNotEmpty())
                    <h3 class="text-base font-bold text-[#003366] mb-2">CCI Professional Courses</h3>
                    <ul class="list-disc pl-6 mb-6 space-y-1 text-sm">
                        @foreach ($courses as $c)
                            <li><a href="{{ route('programs.show', $c->slug) }}" class="text-[#0066cc] hover:underline">{{ $c->title }}</a></li>
                        @endforeach
                    </ul>
                @endif

                @if ($achievers->isNotEmpty())
                    <h3 class="text-base font-bold text-[#003366] mb-2">Gold Medalists &amp; Position Holders</h3>
                    <ul class="list-disc pl-6 mb-6 space-y-1 text-sm">
                        @foreach ($achievers as $ach)
                            <li>
                                <a href="{{ $ach->type === 'gold_medalist' ? route('campus.gold-medalists') : route('campus.position-holders') }}" class="text-[#0066cc] hover:underline">
                                    {{ $ach->name }} ({{ $ach->type === 'gold_medalist' ? 'Gold Medalist' : 'Position Holder' }})
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif

                @if ($stories->isNotEmpty())
                    <h3 class="text-base font-bold text-[#003366] mb-2">Success Stories</h3>
                    <ul class="list-disc pl-6 mb-6 space-y-1 text-sm">
                        @foreach ($stories as $story)
                            <li><a href="{{ $story->target_url }}" class="text-[#0066cc] hover:underline">{{ $story->name }}</a></li>
                        @endforeach
                    </ul>
                @endif

                @if ($events->isNotEmpty())
                    <h3 class="text-base font-bold text-[#003366] mb-2">Happenings at VUCCI</h3>
                    <ul class="list-disc pl-6 space-y-1 text-sm">
                        @foreach ($events as $event)
                            <li><a href="{{ route('campus.event', $event->slug) }}" class="text-[#0066cc] hover:underline">{{ $event->title }} — {{ $event->subtitle }}</a></li>
                        @endforeach
                    </ul>
                @endif
            @endif
        </div>
    </div>

    @include('partials.sidebar')
</section>
@endsection
