@extends('admin.layouts.app')

@section('title', 'Success Stories')
@section('page-title', 'Success Stories')

@section('content')
<div class="flex justify-between items-center mb-5">
    <p class="text-xs text-slate-500">Manage student success stories shown on the homepage.</p>
    <a href="{{ route('admin.success-stories.create') }}" class="px-4 py-2 rounded-lg bg-[#003366] hover:bg-[#0066cc] text-white text-xs font-bold transition">+ Add Story</a>
</div>

<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
    <table class="w-full text-left text-xs">
        <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 uppercase">
            <tr>
                <th class="px-4 py-3 w-12">Sr#</th>
                <th class="px-4 py-3">Photo</th>
                <th class="px-4 py-3">Student Name</th>
                <th class="px-4 py-3">Target URL</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach ($stories as $s)
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3 font-bold text-slate-500">{{ $loop->iteration }}</td>
                    <td class="px-4 py-3"><img src="{{ asset($s->image_path) }}" alt="{{ $s->name }}" class="w-12 h-12 object-cover object-top rounded border"></td>
                    <td class="px-4 py-3 font-bold text-slate-900">{{ $s->name }}</td>
                    <td class="px-4 py-3 text-slate-500">{{ $s->target_url }}</td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $s->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                            {{ $s->is_active ? 'Active' : 'Hidden' }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-right">
                        <div class="inline-flex items-center gap-1.5">
                            <a href="{{ route('admin.success-stories.edit', $s) }}" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-blue-50 hover:bg-[#0066cc] text-[#0066cc] hover:text-white text-[11px] font-bold transition">
                                <i class="fa fa-pencil"></i> Edit
                            </a>
                            <form action="{{ route('admin.success-stories.destroy', $s) }}" method="POST" class="inline" onsubmit="return confirm('Delete this story?')">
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
<div class="mt-4">{{ $stories->links() }}</div>
@endsection
