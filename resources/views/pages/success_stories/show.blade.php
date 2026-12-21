@extends('layouts.app')

@section('title', $story['title'] . ' - Success Story - CCI VU Sialkot')

@section('hero')
<div class="bg-gradient-to-r from-[#0a192f] via-[#003366] to-[#004b8d] text-white mt-[72px] md:mt-[103px] py-10 px-4 border-b border-slate-800">
    <div class="max-w-7xl mx-auto">
        <span class="text-xs text-sky-300 font-semibold uppercase tracking-wider">Student Achievement</span>
        <h1 class="text-2xl sm:text-3xl md:text-4xl font-extrabold tracking-tight mt-1">{{ $story['title'] }}</h1>
    </div>
</div>
@endsection

@section('content')
<section class="max-w-7xl mx-auto bg-white px-4 sm:px-6 py-10 flex flex-col lg:flex-row gap-8">
    <div class="w-full lg:w-[70%] space-y-6">
        <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm flex flex-col md:flex-row gap-6 items-start">
            <img src="{{ asset($story['image']) }}" alt="{{ $story['title'] }}"
                 class="w-full md:w-64 h-64 object-cover object-top rounded-xl border border-slate-200 shrink-0">
            <div class="space-y-3 text-sm text-slate-700 leading-relaxed text-justify">
                @foreach ($story['paragraphs'] as $p)
                    <p>{{ $p }}</p>
                @endforeach
            </div>
        </div>

        <div class="pt-2">
            <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">More Success Stories</h4>
            <div class="flex flex-wrap gap-2">
                @foreach ($allStories as $sSlug => $sData)
                    <a href="{{ route('success-stories.show', $sSlug) }}"
                       class="px-3.5 py-1.5 rounded-full text-xs font-semibold border transition {{ $sSlug === $slug ? 'bg-[#003366] text-white border-[#003366]' : 'bg-slate-50 text-slate-700 border-slate-200 hover:border-[#0066cc] hover:text-[#0066cc]' }}">
                        {{ $sData['title'] }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    @include('partials.sidebar')
</section>
@endsection
