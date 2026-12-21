@extends('layouts.app')

@section('title', 'Faculty at CCI - Computer Connection Institute VU Sialkot')

@section('hero')
<div class="bg-gradient-to-r from-[#0a192f] via-[#003366] to-[#004b8d] text-white mt-[72px] md:mt-[103px] py-10 px-4 border-b border-slate-800">
    <div class="max-w-7xl mx-auto">
        <span class="text-xs text-sky-300 font-semibold uppercase tracking-wider">Campus Life • Administration &amp; Academics</span>
        <h1 class="text-2xl sm:text-3xl md:text-4xl font-extrabold tracking-tight mt-1">Faculty at CCI ({{ $members->count() }})</h1>
    </div>
</div>
@endsection

@section('content')
<section class="max-w-7xl mx-auto bg-white px-4 sm:px-6 py-10 flex flex-col lg:flex-row gap-8">
    <div class="w-full lg:w-[70%]">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 uppercase text-xs">
                    <tr>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Designation</th>
                        <th class="px-4 py-3">Qualification</th>
                        <th class="px-4 py-3">Area</th>
                        <th class="px-4 py-3">Email</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($members as $m)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 font-bold text-slate-900">{{ $m->name }}</td>
                            <td class="px-4 py-3 text-slate-700">{{ $m->designation }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $m->qualification ?: '—' }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $m->department ?: '—' }}</td>
                            <td class="px-4 py-3 text-[#0066cc]">{{ $m->email }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @include('partials.sidebar')
</section>
@endsection
