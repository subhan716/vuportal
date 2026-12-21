@extends('admin.layouts.app')
@section('title', 'Faculty')
@section('page-title', 'Campus Faculty Directory')

@section('content')
<div class="flex justify-between items-center mb-5">
    <p class="text-xs text-slate-500">Manage faculty and administration staff.</p>
    <a href="{{ route('admin.faculty.create') }}" class="px-4 py-2 rounded-lg bg-[#003366] hover:bg-[#0066cc] text-white text-xs font-bold transition">+ Add Member</a>
</div>

<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
    <table class="w-full text-left text-xs">
        <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 uppercase">
            <tr>
                <th class="px-4 py-3 w-12">Sr#</th>
                <th class="px-4 py-3">Name</th>
                <th class="px-4 py-3">Designation</th>
                <th class="px-4 py-3">Campus</th>
                <th class="px-4 py-3">Email</th>
                <th class="px-4 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach ($members as $m)
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3 font-bold text-slate-500">{{ $loop->iteration }}</td>
                    <td class="px-4 py-3 font-bold text-slate-900">{{ $m->name }}</td>
                    <td class="px-4 py-3 text-slate-600">{{ $m->designation }}</td>
                    <td class="px-4 py-3 text-slate-600">{{ $m->campus }}</td>
                    <td class="px-4 py-3 text-slate-500">{{ $m->email }}</td>
                    <td class="px-4 py-3 text-right">
                        <div class="inline-flex items-center gap-1.5">
                            <a href="{{ route('admin.faculty.edit', $m) }}" class="px-2.5 py-1 rounded-lg bg-blue-50 hover:bg-[#0066cc] text-[#0066cc] hover:text-white text-[11px] font-bold transition">Edit</a>
                            <form action="{{ route('admin.faculty.destroy', $m) }}" method="POST" class="inline" onsubmit="return confirm('Delete this member?')">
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
<div class="mt-4">{{ $members->links() }}</div>
@endsection
