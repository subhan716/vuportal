@extends('admin.layouts.app')
@section('title', 'Achievers')
@section('page-title', 'Gold Medalists & Position Holders')

@section('content')
<div class="flex flex-wrap justify-between items-center gap-3 mb-5">
    <div class="flex flex-wrap items-center gap-2 text-xs font-semibold">
        <a href="{{ route('admin.achievers.index') }}" class="px-3 py-1.5 rounded-lg {{ !$type ? 'bg-[#003366] text-white' : 'bg-white border border-slate-200 text-slate-700' }}">All</a>
        <a href="{{ route('admin.achievers.index', ['type' => 'gold_medalist']) }}" class="px-3 py-1.5 rounded-lg {{ $type === 'gold_medalist' ? 'bg-[#003366] text-white' : 'bg-white border border-slate-200 text-slate-700' }}">Gold Medalists</a>
        <a href="{{ route('admin.achievers.index', ['type' => 'position_holder']) }}" class="px-3 py-1.5 rounded-lg {{ $type === 'position_holder' ? 'bg-[#003366] text-white' : 'bg-white border border-slate-200 text-slate-700' }}">Position Holders</a>
        <form action="{{ route('admin.achievers.index') }}" method="GET" class="flex items-center gap-1.5 ml-2">
            @if ($type) <input type="hidden" name="type" value="{{ $type }}"> @endif
            <input type="text" name="q" value="{{ $q ?? '' }}" placeholder="Search student..."
                   class="px-3 py-1.5 rounded-lg border border-slate-300 text-xs w-44 focus:outline-none focus:border-[#0066cc]">
            <button type="submit" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold cursor-pointer">Search</button>
        </form>
    </div>
    <a href="{{ route('admin.achievers.create') }}" class="px-4 py-2 rounded-lg bg-[#003366] hover:bg-[#0066cc] text-white text-xs font-bold transition">+ Add Achiever</a>
</div>

<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
    <table class="w-full text-left text-xs">
        <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 uppercase">
            <tr>
                <th class="px-4 py-3 w-12">Sr#</th>
                <th class="px-4 py-3">Student</th>
                <th class="px-4 py-3">Type</th>
                <th class="px-4 py-3">Degree / Group</th>
                <th class="px-4 py-3">CGPA</th>
                <th class="px-4 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach ($achievers as $a)
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3 font-bold text-slate-500">{{ ($achievers->firstItem() ?? 1) + $loop->index }}</td>
                    <td class="px-4 py-3 font-bold text-slate-900">{{ $a->name }}</td>
                    <td class="px-4 py-3 uppercase text-[10px] font-bold text-[#0066cc]">{{ str_replace('_', ' ', $a->type) }}</td>
                    <td class="px-4 py-3 text-slate-600">{{ $a->degree }} <span class="text-slate-400">({{ $a->convocation_group }})</span></td>
                    <td class="px-4 py-3 font-semibold">{{ $a->cgpa }}</td>
                    <td class="px-4 py-3 text-right">
                        <div class="inline-flex items-center gap-1.5">
                            <a href="{{ route('admin.achievers.edit', $a) }}" class="px-2.5 py-1 rounded-lg bg-blue-50 hover:bg-[#0066cc] text-[#0066cc] hover:text-white text-[11px] font-bold transition">Edit</a>
                            <form action="{{ route('admin.achievers.destroy', $a) }}" method="POST" class="inline" onsubmit="return confirm('Delete this achiever?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="px-2.5 py-1 rounded-lg bg-red-50 hover:bg-red-600 text-red-600 hover:text-white text-[11px] font-bold transition cursor-pointer">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $achievers->links() }}</div>
@endsection
