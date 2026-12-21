@extends('layouts.app')

@section('title', 'Page Not Found (404) - CCI VU Sialkot')

@section('hero')
<div class="bg-gradient-to-r from-[#0a192f] via-[#003366] to-[#004b8d] text-white mt-[72px] md:mt-[103px] py-10 px-4 border-b border-slate-800">
    <div class="max-w-7xl mx-auto">
        <span class="text-xs text-sky-300 font-semibold uppercase tracking-wider">Error 404</span>
        <h1 class="text-2xl sm:text-3xl md:text-4xl font-extrabold tracking-tight mt-1">Page Not Found</h1>
    </div>
</div>
@endsection

@section('content')
<section class="max-w-3xl mx-auto px-4 py-16 text-center space-y-5">
    <div class="text-6xl font-extrabold text-[#003366]">404</div>
    <h2 class="text-xl font-bold text-slate-900">The page you are looking for could not be found.</h2>
    <p class="text-sm text-slate-600">It may have been moved, unpublished, or the URL might be incorrect.</p>
    <div class="flex justify-center gap-3 pt-2">
        <a href="{{ route('home') }}" class="px-6 py-2.5 rounded-xl bg-[#003366] hover:bg-[#0066cc] text-white text-xs font-bold shadow-sm transition">
            &larr; Back to Home
        </a>
        <a href="{{ route('contact') }}" class="px-6 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
            Contact Support
        </a>
    </div>
</section>
@endsection
