@extends('layouts.app')

@section('title', 'Campus Facilities - Computer Connection Institute VU Sialkot')

@section('hero')
<div class="bg-gradient-to-r from-[#0a192f] via-[#003366] to-[#004b8d] text-white mt-[72px] md:mt-[103px] py-10 px-4 border-b border-slate-800">
    <div class="max-w-7xl mx-auto">
        <span class="text-xs text-sky-300 font-semibold uppercase tracking-wider">Campus Life • Infrastructure</span>
        <h1 class="text-2xl sm:text-3xl md:text-4xl font-extrabold tracking-tight mt-1">Campus Facilities</h1>
    </div>
</div>
@endsection

@section('content')
<section class="max-w-7xl mx-auto bg-white px-4 sm:px-6 py-10 flex flex-col lg:flex-row gap-8">
    <div class="w-full lg:w-[70%] space-y-6">
        <div class="bg-slate-50 border border-slate-200/80 rounded-2xl p-6 text-sm text-slate-700 leading-relaxed text-justify">
            Computer Connection Institute is centrally and conveniently located in Sialkot city to enable both male and female students to conveniently attend classes at any time of the day. It is carefully planned to provide excellent educational facilities to its students, faculty and staff, and above all creates an environment conducive to learning.
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm text-slate-700">
            @foreach ([
                'Two campuses consisting of 360+ computer systems',
                'All systems supported by UPS (uninterrupted power supplies)',
                'DSL Facility 75 Mbps Bandwidth',
                'Computer Labs, Classrooms & Lecture Halls',
                'Modern Training Equipment (Projectors, Plasma, etc.)',
                'Library & Dish Antenna tuned to Paksat1 Transmissions',
                'Independent power generation (80, 75, 55, 50 KVA Diesel Generators)',
                'Offering BS, Masters, PGD, ADP, Specializations & Zero Semester',
                'CCI short courses (IT Office, Web, Graphic Design, CCNA, Peachtree)',
                'Indoor Sports Facilities & Cafeterias',
            ] as $item)
                <div class="bg-white border border-slate-200 rounded-xl p-4 shadow-sm flex items-start gap-2.5">
                    <span class="w-2 h-2 rounded-full bg-[#0066cc] mt-1.5 shrink-0"></span>
                    <span>{{ $item }}</span>
                </div>
            @endforeach
        </div>
    </div>

    @include('partials.sidebar')
</section>
@endsection
