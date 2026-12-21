@extends('layouts.app')

@section('title', 'Gold Medalists - Computer Connection Institute VU Sialkot')

@section('hero')
<div class="bg-gradient-to-r from-[#0a192f] via-[#003366] to-[#004b8d] text-white mt-[72px] md:mt-[103px] py-10 px-4 border-b border-slate-800">
    <div class="max-w-7xl mx-auto">
        <span class="text-xs text-amber-400 font-semibold uppercase tracking-wider">Academic Distinction</span>
        <h1 class="text-2xl sm:text-3xl md:text-4xl font-extrabold tracking-tight mt-1">Gold Medalists ({{ $achievers->total() }})</h1>
    </div>
</div>
@endsection

@section('content')
<section class="max-w-7xl mx-auto bg-white px-4 sm:px-6 py-10 flex flex-col lg:flex-row gap-8">
    <div class="w-full lg:w-[70%]">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach ($achievers as $item)
                <div class="flex items-center gap-4 bg-white border border-slate-200 p-4 rounded-xl shadow-sm hover:shadow-md transition">
                    @if ($item->image_path)
                        <img src="{{ asset($item->image_path) }}" alt="{{ $item->name }}"
                             class="w-24 h-24 object-cover object-top rounded-lg border border-slate-200 shrink-0">
                    @endif
                    <ul class="text-xs sm:text-sm space-y-1 text-slate-700">
                        <li class="font-bold text-base text-slate-900">{{ $item->name }}</li>
                        @if ($item->degree) <li>{{ $item->degree }}</li> @endif
                        @if ($item->cgpa) <li>{{ $item->cgpa }}</li> @endif
                        @if ($item->position_title) <li class="text-slate-500">{{ $item->position_title }}</li> @endif
                    </ul>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $achievers->links() }}
        </div>
    </div>

    @include('partials.sidebar')
</section>
@endsection
