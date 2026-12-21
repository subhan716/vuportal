@extends('layouts.app')

@section('title', $course->title . ' - CCI VU Sialkot')

@section('hero')
<div class="bg-gradient-to-r from-[#0a192f] via-[#003366] to-[#004b8d] text-white mt-[72px] md:mt-[103px] py-10 px-4 border-b border-slate-800">
    <div class="max-w-7xl mx-auto flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div class="space-y-2">
            <div class="flex items-center gap-2 text-xs text-sky-300 font-semibold uppercase tracking-wider">
                <a href="{{ route('home') }}" class="hover:underline">Home</a>
                <span>/</span>
                <span>CCI Professional Courses</span>
            </div>
            <h1 class="text-2xl sm:text-3xl md:text-4xl font-extrabold tracking-tight">{{ $course->title }}</h1>
            <p class="text-xs sm:text-sm text-slate-300">Hands-on career-focused training at Computer Connection Institute, Sialkot</p>
        </div>
        <div class="flex items-center gap-3 shrink-0">
            <a href="{{ route('contact') }}" class="px-6 py-3 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-sm shadow-lg transition">
                Enroll / Inquire Now &rarr;
            </a>
        </div>
    </div>
</div>
@endsection

@section('content')
<section class="max-w-7xl mx-auto bg-white px-4 sm:px-6 py-10 flex flex-col lg:flex-row gap-8">
    <div class="w-full lg:w-[70%] space-y-6">
        <div class="bg-slate-50 border border-slate-200/80 rounded-2xl p-6 flex flex-col sm:flex-row items-start gap-6">
            @if ($course->image_path)
                <div class="w-full sm:w-44 h-44 shrink-0 bg-white rounded-xl border border-slate-200 p-2 flex items-center justify-center shadow-sm">
                    <img src="{{ asset($course->image_path) }}" alt="{{ $course->title }}" class="max-h-full max-w-full object-contain rounded-lg">
                </div>
            @endif
            <div class="space-y-2 text-sm text-slate-700 leading-relaxed">
                <h2 class="text-lg font-bold text-[#0a192f]">Course Overview</h2>
                <p>{{ $course->overview ?: 'Comprehensive practical training in ' . $course->title . ' designed for students and professionals.' }}</p>
            </div>
        </div>

        <div class="space-y-3">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-extrabold text-slate-900">Course Outline &amp; Syllabus</h2>
                <button type="button" id="toggle-all-modules" class="text-xs font-bold text-[#0066cc] hover:underline cursor-pointer">
                    Expand All
                </button>
            </div>

            <div class="space-y-2.5">
                @foreach ($course->modules as $mod)
                    <details class="curriculum-mod group bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden" {{ $loop->first ? 'open' : '' }}>
                        <summary class="flex items-center justify-between px-5 py-3.5 cursor-pointer list-none bg-slate-50/70 hover:bg-slate-100/70 transition">
                            <span class="text-sm font-bold uppercase tracking-wider text-[#003366]">{{ $mod->title }}</span>
                            <div class="flex items-center gap-3">
                                <span class="px-2.5 py-0.5 rounded-full bg-blue-50 text-[#0066cc] text-[11px] font-bold">
                                    {{ count($mod->topics ?? []) }} Topics
                                </span>
                                <i class="fa fa-chevron-down text-xs text-slate-400 group-open:rotate-180 transition-transform duration-200"></i>
                            </div>
                        </summary>
                        <div class="px-5 py-4 border-t border-slate-100">
                            <ul class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-1.5 text-sm text-slate-600 list-disc pl-4">
                                @foreach ($mod->topics ?? [] as $topic)
                                    <li>{{ $topic }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </details>
                @endforeach
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const btn = document.getElementById('toggle-all-modules');
                const mods = document.querySelectorAll('.curriculum-mod');
                let expanded = false;
                btn?.addEventListener('click', () => {
                    expanded = !expanded;
                    mods.forEach((m) => m.open = expanded);
                    btn.textContent = expanded ? 'Collapse All' : 'Expand All';
                });
            });
        </script>

        <div class="pt-4">
            <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">Explore Other CCI Courses</h4>
            <div class="flex flex-wrap gap-2">
                @foreach ($allCourses as $c)
                    <a href="{{ route('programs.show', $c->slug) }}"
                       class="px-3.5 py-1.5 rounded-full text-xs font-semibold border transition {{ $c->slug === $slug ? 'bg-[#003366] text-white border-[#003366]' : 'bg-slate-50 text-slate-700 border-slate-200 hover:border-[#0066cc] hover:text-[#0066cc]' }}">
                        {{ $c->title }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    @include('partials.sidebar')
</section>
@endsection
