@extends('layouts.app')

@section('title', 'Campus Event Gallery - Computer Connection Institute VU Sialkot')

@section('hero')
<div class="himage"></div>
@endsection

@section('content')
<section class="max-w-7xl mx-auto bg-white px-4 sm:px-6 py-10">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between border-b border-slate-200 pb-4 mb-8 gap-3">
        <div>
            <span class="text-xs font-bold uppercase tracking-widest text-[#0066cc]">Campus Life Archive</span>
            <h1 class="text-2xl md:text-3xl font-extrabold text-slate-900 mt-1">All Happenings at VUCCI ({{ $events->total() }} Events)</h1>
        </div>
        <a href="{{ route('home') }}" class="text-sm font-semibold text-[#0066cc] hover:underline">&larr; Back to Home</a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($events as $event)
            <a href="{{ route('campus.event', $event->slug) }}"
               class="group bg-white rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 overflow-hidden flex flex-col">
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
                        <p class="text-xs text-slate-500 mt-1">{{ $event->subtitle }}</p>
                    </div>
                    <span class="inline-flex items-center gap-1 text-xs font-bold text-[#0066cc] mt-4">
                        View Gallery <i class="fa fa-arrow-right text-[10px] transition-transform group-hover:translate-x-1"></i>
                    </span>
                </div>
            </a>
        @endforeach
    </div>

    <div class="mt-8">
        {{ $events->links() }}
    </div>
</section>
@endsection
