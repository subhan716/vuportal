@extends('admin.layouts.app')

@section('title', 'Admin Users')
@section('page-title', 'Admin Users & Roles')

@section('content')
<div class="flex justify-between items-center mb-5">
    <p class="text-xs text-slate-500">Manage administrator accounts and role-based access control.</p>
    <a href="{{ route('admin.users.create') }}" class="px-4 py-2 rounded-lg bg-[#003366] hover:bg-[#0066cc] text-white text-xs font-bold transition">
        + Add Admin User
    </a>
</div>

<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
    <table class="w-full text-left text-xs">
        <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 uppercase">
            <tr>
                <th class="px-4 py-3 w-12">Sr#</th>
                <th class="px-4 py-3">Name</th>
                <th class="px-4 py-3">Email</th>
                <th class="px-4 py-3">Role</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3">Last Login</th>
                <th class="px-4 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach ($users as $u)
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3 font-bold text-slate-500">{{ $loop->iteration }}</td>
                    <td class="px-4 py-3 font-bold text-slate-900">{{ $u->name }}</td>
                    <td class="px-4 py-3 text-slate-600">{{ $u->email }}</td>
                    <td class="px-4 py-3 uppercase font-semibold text-blue-700">{{ str_replace('_', ' ', $u->role) }}</td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $u->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                            {{ $u->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-slate-500">{{ $u->last_login_at?->diffForHumans() ?? 'Never' }}</td>
                    <td class="px-4 py-3 text-right">
                        <div class="inline-flex items-center gap-1.5">
                            <a href="{{ route('admin.users.edit', $u) }}" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-blue-50 hover:bg-[#0066cc] text-[#0066cc] hover:text-white text-[11px] font-bold transition">
                                <i class="fa fa-pencil"></i> Edit
                            </a>
                            @if ($u->id !== auth()->id())
                                <form action="{{ route('admin.users.destroy', $u) }}" method="POST" class="inline" onsubmit="return confirm('Delete this user?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-red-50 hover:bg-red-600 text-red-600 hover:text-white text-[11px] font-bold transition cursor-pointer">
                                        <i class="fa fa-trash"></i> Delete
                                    </button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $users->links() }}</div>
@endsection
