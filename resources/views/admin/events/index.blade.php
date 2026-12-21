@extends('admin.layouts.app')

@section('title', 'Campus Events')
@section('page-title', 'Campus Events & Galleries')

@section('content')
<div class="flex flex-wrap justify-between items-center gap-3 mb-5">
    <form action="{{ route('admin.events.index') }}" method="GET" class="flex items-center gap-2">
        <input type="text" name="q" value="{{ $q ?? '' }}" placeholder="Search events..."
               class="px-3 py-1.5 rounded-lg border border-slate-300 text-xs w-56 focus:outline-none focus:border-[#0066cc]">
        <button type="submit" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold cursor-pointer">Search</button>
    </form>
    <a href="{{ route('admin.events.create') }}" class="px-4 py-2 rounded-lg bg-[#003366] hover:bg-[#0066cc] text-white text-xs font-bold transition">+ Add Event</a>
</div>

<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
    <table class="w-full text-left text-xs">
        <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 uppercase">
            <tr>
                <th class="px-4 py-3 w-12">Sr#</th>
                <th class="px-4 py-3">Thumbnail</th>
                <th class="px-4 py-3">Event Title</th>
                <th class="px-4 py-3">Photos</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach ($events as $ev)
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3 font-bold text-slate-500">{{ ($events->firstItem() ?? 1) + $loop->index }}</td>
                    <td class="px-4 py-3"><img src="{{ asset($ev->thumbnail_path) }}" alt="{{ $ev->title }}" class="w-16 h-12 object-cover rounded border"></td>
                    <td class="px-4 py-3">
                        <div class="font-bold text-slate-900">{{ $ev->title }}</div>
                        <div class="text-slate-500 text-[11px]">{{ $ev->subtitle }}</div>
                    </td>
                    <td class="px-4 py-3 font-semibold text-[#0066cc]">{{ $ev->photos_count }}</td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $ev->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                            {{ $ev->is_active ? 'Active' : 'Hidden' }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-right">
                        <div class="inline-flex items-center gap-1.5">
                            <a href="{{ route('admin.events.edit', $ev) }}" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-blue-50 hover:bg-[#0066cc] text-[#0066cc] hover:text-white text-[11px] font-bold transition">
                                <i class="fa fa-pencil"></i> Edit
                            </a>
                            <form action="{{ route('admin.events.destroy', $ev) }}" method="POST" class="inline" onsubmit="return confirm('Delete this event and all its photos?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-red-50 hover:bg-red-600 text-red-600 hover:text-white text-[11px] font-bold transition cursor-pointer">
                                    <i class="fa fa-trash"></i> Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $events->links() }}</div>
@endsection
