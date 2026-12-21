@extends('layouts.app')

@section('title', 'Protection Against Harassment Policy - CCI VU Sialkot')

@section('hero')
<div class="bg-gradient-to-r from-[#0a192f] via-[#003366] to-[#004b8d] text-white mt-[72px] md:mt-[103px] py-10 px-4 border-b border-slate-800">
    <div class="max-w-7xl mx-auto flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <span class="text-xs text-sky-300 font-semibold uppercase tracking-wider">HEC Policy &amp; Compliance</span>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight mt-1">Protection Against Harassment of Women at the Workplace</h1>
        </div>
        <a href="{{ asset('images/harassment-of-women/harassment-women.pdf') }}" target="_blank"
           class="px-5 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-xs shadow transition shrink-0">
            Download Policy PDF
        </a>
    </div>
</div>
@endsection

@section('content')
<section class="max-w-7xl mx-auto bg-white px-4 sm:px-6 py-10 flex flex-col lg:flex-row gap-8">
    <div class="w-full lg:w-[70%] space-y-6">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <a href="{{ asset('images/harassment-of-women/harassment-women-01.webp') }}" target="_blank"
               class="block rounded-xl overflow-hidden border border-slate-200 shadow-sm hover:shadow-lg transition">
                <img src="{{ asset('images/harassment-of-women/harassment-women-01.webp') }}" alt="HEC Policy Page 1" class="w-full h-auto object-cover">
            </a>
            <a href="{{ asset('images/harassment-of-women/harassment-women-02.webp') }}" target="_blank"
               class="block rounded-xl overflow-hidden border border-slate-200 shadow-sm hover:shadow-lg transition">
                <img src="{{ asset('images/harassment-of-women/harassment-women-02.webp') }}" alt="HEC Policy Page 2" class="w-full h-auto object-cover">
            </a>
        </div>

        <div class="bg-slate-50 border border-slate-200 rounded-2xl p-6 space-y-3 text-sm text-slate-700">
            <h3 class="text-base font-bold text-[#0a192f]">Campus Focal Persons</h3>
            <p><strong>Railway Road Campus:</strong> <em>Ms. Memoona Ilyas</em> — Contact: 052 45898908-09 | Email: memoona@cci.edu.pk</p>
            <p><strong>Shahabpura Campus:</strong> <em>Ms. Fatima Jawad</em> — Contact: 052 3258906-07 | Email: fatima@cci.edu.pk</p>
        </div>
    </div>

    @include('partials.sidebar')
</section>
@endsection
