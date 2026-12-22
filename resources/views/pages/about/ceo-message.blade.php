@extends('layouts.app')

@section('title', 'CEO Message - Computer Connection Institute VU Sialkot')

@section('hero')
<div class="bg-gradient-to-r from-[#0a192f] via-[#003366] to-[#004b8d] text-white mt-[72px] md:mt-[103px] py-10 px-4 border-b border-slate-800">
    <div class="max-w-7xl mx-auto">
        <span class="text-xs text-sky-300 font-semibold uppercase tracking-wider">About CCI • Leadership</span>
        <h1 class="text-2xl sm:text-3xl md:text-4xl font-extrabold tracking-tight mt-1">CEO Message</h1>
    </div>
</div>
@endsection

@section('content')
<section class="max-w-7xl mx-auto bg-white px-4 sm:px-6 py-10 flex flex-col lg:flex-row gap-8">
    <div class="w-full lg:w-[70%]">
        <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm space-y-5 text-sm text-slate-700 leading-relaxed">
            <div class="flex flex-col sm:flex-row gap-5 items-start">
                <img src="{{ asset('images/ceo.jpg') }}" alt="Sohail Amir Khan - CEO of CCI"
                     class="w-40 h-40 object-cover object-[21%_50%] rounded-xl border border-slate-200 shadow-sm shrink-0">
                <div class="space-y-3">
                    <p class="font-bold text-base text-[#0066cc]">Sohail Khan (CEO of CCI)</p>
                    <p>Establishment of Virtual University in March 2002 by the Government of Pakistan is a dream come true both for the Male and Female students aspiring Higher Education (working or home based) and their parents.</p>
                    <p>We are all aware that IT revolution has impacted the field of education all over the world. On-line universities are extending around the world and offering degree programs at a fraction of the cost of conventional universities.</p>
                    <p>Underdeveloped countries like ours need to spread Higher Education on emergency bases, and it is not possible for the Government to establish universities all over Pakistan to accommodate large number of students and provide them quality education and afford world class professors.</p>
                    <p>Virtual University of Pakistan provides quality education from Gwadar to Gilgit.</p>
                </div>
            </div>
            <div class="pt-3 border-t border-slate-100">
                <p class="font-bold text-[#0a192f] mb-2">Virtual University Offers:</p>
                <ul class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                    <li><strong>(a)</strong> Internationally recognized degree</li>
                    <li><strong>(b)</strong> Affordable Fee</li>
                    <li><strong>(c)</strong> Country best professors</li>
                    <li><strong>(d)</strong> Education to both males and females in their home towns</li>
                </ul>
            </div>
        </div>
    </div>

    @include('partials.sidebar')
</section>
@endsection
