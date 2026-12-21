@extends('layouts.app')

@section('title', 'Affiliations - Computer Connection Institute VU Sialkot')

@section('hero')
<div class="bg-gradient-to-r from-[#0a192f] via-[#003366] to-[#004b8d] text-white mt-[72px] md:mt-[103px] py-10 px-4 border-b border-slate-800">
    <div class="max-w-7xl mx-auto">
        <span class="text-xs text-sky-300 font-semibold uppercase tracking-wider">About CCI • Accreditations</span>
        <h1 class="text-2xl sm:text-3xl md:text-4xl font-extrabold tracking-tight mt-1">Affiliations &amp; Accreditations</h1>
    </div>
</div>
@endsection

@section('content')
<section class="max-w-7xl mx-auto bg-white px-4 sm:px-6 py-10 flex flex-col lg:flex-row gap-8">
    <div class="w-full lg:w-[70%] space-y-4">
        <p class="text-sm text-slate-600">Computer Connection Institute is affiliated / accredited with the following organizations:</p>
        <div class="space-y-3 text-sm text-slate-700">
            @foreach ([
                ['Virtual University of Govt. of Pakistan', 'Computer Connection Institute is the Sialkot Virtual Campus of Virtual University of Government of Pakistan, offering MS, BS, M.Ed., Diplomas, ADP, B.Ed., Additional Specializations, Zero Semester, and Professional Certificate programs.'],
                ['Pakistan Computer Bureau of Govt. of Pakistan', 'Ministry of Information Technology, Islamabad has chosen CCI as Computer Training Institute for Government Employees of Pakistan.'],
                ['Skill Development Council of Govt. of Pakistan', 'Extended accreditation to CCI to conduct one-year advance diploma courses (DIT Advance).'],
                ['The UN Information Center', 'Chosen CCI to conduct on-line training for journalists on World Press Freedom Day Workshop and ongoing programs.'],
            ] as [$title, $desc])
                <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm">
                    <h3 class="font-bold text-[#0a192f] mb-1">{{ $title }}</h3>
                    <p class="text-slate-600 leading-relaxed">{{ $desc }}</p>
                </div>
            @endforeach
        </div>
    </div>

    @include('partials.sidebar')
</section>
@endsection
