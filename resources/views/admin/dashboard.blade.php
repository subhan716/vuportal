@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Admin Dashboard')

@section('content')
{{-- Quick Actions Bar --}}
<div class="flex flex-wrap items-center justify-between gap-3 mb-6">
    <div>
        <h2 class="text-base font-bold text-slate-900">Welcome back, {{ auth()->user()->name }}</h2>
        <p class="text-xs text-slate-500">Overview of Computer Connection Institute • VU Sialkot Portal</p>
    </div>
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('admin.events.create') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-[#003366] hover:bg-[#0066cc] text-white text-xs font-bold shadow-sm transition">
            <i class="fa fa-plus"></i> New Event
        </a>
        <a href="{{ route('admin.sliders.create') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-white border border-slate-200 hover:border-[#0066cc] text-slate-700 hover:text-[#0066cc] text-xs font-bold shadow-sm transition">
            <i class="fa fa-picture-o"></i> New Slider
        </a>
        <a href="{{ route('admin.important-dates.create') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-white border border-slate-200 hover:border-[#0066cc] text-slate-700 hover:text-[#0066cc] text-xs font-bold shadow-sm transition">
            <i class="fa fa-calendar"></i> New Notice
        </a>
    </div>
</div>

{{-- KPI Cards --}}
<div class="grid grid-cols-2 lg:grid-cols-6 gap-4 mb-8">
    @foreach ([
        ['Hero Sliders', $stats['sliders'], 'fa-picture-o', 'bg-blue-50 text-blue-600'],
        ['Important Dates', $stats['important_dates'], 'fa-calendar', 'bg-sky-50 text-sky-600'],
        ['Campus Events', $stats['events'], 'fa-camera', 'bg-indigo-50 text-indigo-600'],
        ['Gallery Photos', $stats['event_photos'], 'fa-photo', 'bg-purple-50 text-purple-600'],
        ['Success Stories', $stats['success_stories'], 'fa-trophy', 'bg-emerald-50 text-emerald-600'],
        ['New Inquiries', $stats['pending_inquiries'], 'fa-envelope', 'bg-amber-50 text-amber-600'],
    ] as [$label, $val, $icon, $cls])
        <div class="bg-white rounded-xl border border-slate-200/80 p-4 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500">{{ $label }}</span>
                <span class="w-8 h-8 rounded-lg {{ $cls }} flex items-center justify-center text-sm">
                    <i class="fa {{ $icon }}"></i>
                </span>
            </div>
            <div class="text-2xl font-extrabold text-slate-900 mt-2">{{ number_format($val) }}</div>
        </div>
    @endforeach
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
        <h2 class="text-sm font-bold text-slate-900 mb-4 pb-2 border-b border-slate-100">Recent Contact Inquiries</h2>
        @if ($recentInquiries->isEmpty())
            <p class="text-xs text-slate-500">No inquiries submitted yet.</p>
        @else
            <div class="space-y-3">
                @foreach ($recentInquiries as $inq)
                    <div class="p-3 rounded-lg bg-slate-50 border border-slate-100 text-xs">
                        <div class="flex justify-between font-bold text-slate-800">
                            <span>{{ $inq->name }}</span>
                            <span class="uppercase text-[10px] px-2 py-0.5 rounded bg-amber-100 text-amber-800">{{ $inq->status }}</span>
                        </div>
                        <div class="text-slate-500 mt-0.5">{{ $inq->email }} • {{ $inq->phone }}</div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
        <h2 class="text-sm font-bold text-slate-900 mb-4 pb-2 border-b border-slate-100">Recent Admin Activity</h2>
        @if ($recentLogs->isEmpty())
            <p class="text-xs text-slate-500">No activity recorded yet.</p>
        @else
            <div class="space-y-2.5 text-xs">
                @foreach ($recentLogs as $log)
                    <div class="flex items-center justify-between py-1.5 border-b border-slate-100 last:border-0">
                        <div>
                            <span class="font-bold text-slate-800">{{ $log->user?->name ?? 'System' }}</span>
                            <span class="text-slate-600">— {{ $log->description ?? $log->action }}</span>
                        </div>
                        <span class="text-[11px] text-slate-400">{{ $log->created_at->diffForHumans() }}</span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
