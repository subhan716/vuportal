@extends('admin.layouts.app')
@section('title', 'Inquiries Inbox')
@section('page-title', 'Contact Inquiries Inbox')

@section('content')
<div class="flex flex-wrap justify-between items-center gap-3 mb-5">
    <div class="flex gap-2 text-xs font-semibold">
        <a href="{{ route('admin.inquiries.index') }}" class="px-3 py-1.5 rounded-lg {{ !$status ? 'bg-[#003366] text-white' : 'bg-white border border-slate-200 text-slate-700' }}">All</a>
        <a href="{{ route('admin.inquiries.index', ['status' => 'new']) }}" class="px-3 py-1.5 rounded-lg {{ $status === 'new' ? 'bg-[#003366] text-white' : 'bg-white border border-slate-200 text-slate-700' }}">New</a>
        <a href="{{ route('admin.inquiries.index', ['status' => 'in_progress']) }}" class="px-3 py-1.5 rounded-lg {{ $status === 'in_progress' ? 'bg-[#003366] text-white' : 'bg-white border border-slate-200 text-slate-700' }}">In Progress</a>
        <a href="{{ route('admin.inquiries.index', ['status' => 'resolved']) }}" class="px-3 py-1.5 rounded-lg {{ $status === 'resolved' ? 'bg-[#003366] text-white' : 'bg-white border border-slate-200 text-slate-700' }}">Resolved</a>
    </div>
    <a href="{{ route('admin.inquiries.export') }}" class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition">
        <i class="fa fa-download mr-1"></i> Export CSV
    </a>
</div>

<div class="space-y-4">
    @forelse ($inquiries as $inq)
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <div class="flex flex-wrap justify-between items-start gap-4">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">{{ $inq->name }}</h3>
                    <p class="text-xs text-slate-500">{{ $inq->email }} • {{ $inq->phone ?? 'N/A' }} • {{ $inq->created_at->format('d M Y, h:i A') }}</p>
                    <p class="text-sm text-slate-700 mt-2">{{ $inq->inquiry }}</p>
                </div>
                <div class="flex items-center gap-2">
                    <form action="{{ route('admin.inquiries.update', $inq) }}" method="POST" class="flex items-center gap-2">
                        @csrf @method('PATCH')
                        <select name="status" class="px-2.5 py-1 rounded-lg border border-slate-300 text-xs font-semibold">
                            <option value="new" @selected($inq->status === 'new')>New</option>
                            <option value="in_progress" @selected($inq->status === 'in_progress')>In Progress</option>
                            <option value="resolved" @selected($inq->status === 'resolved')>Resolved</option>
                        </select>
                        <button type="submit" class="px-3 py-1 rounded-lg bg-[#003366] text-white text-xs font-bold cursor-pointer">Update</button>
                    </form>
                    <form action="{{ route('admin.inquiries.destroy', $inq) }}" method="POST" onsubmit="return confirm('Delete this inquiry?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="px-2.5 py-1 rounded-lg bg-red-50 hover:bg-red-600 text-red-600 hover:text-white text-xs font-bold cursor-pointer transition">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="bg-white rounded-xl border border-slate-200 p-8 text-center text-xs text-slate-500">
            No inquiries found.
        </div>
    @endforelse
</div>
<div class="mt-4">{{ $inquiries->links() }}</div>
@endsection
