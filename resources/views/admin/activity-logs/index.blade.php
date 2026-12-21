@extends('admin.layouts.app')

@section('title', 'Activity Logs')
@section('page-title', 'System Audit Trail')

@section('content')
<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
    <table class="w-full text-left text-xs">
        <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 uppercase">
            <tr>
                <th class="px-4 py-3 w-12">Sr#</th>
                <th class="px-4 py-3">User</th>
                <th class="px-4 py-3">Action</th>
                <th class="px-4 py-3">Description</th>
                <th class="px-4 py-3">IP Address</th>
                <th class="px-4 py-3">Timestamp</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach ($logs as $log)
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3 font-bold text-slate-500">{{ ($logs->firstItem() ?? 1) + $loop->index }}</td>
                    <td class="px-4 py-3 font-bold text-slate-900">{{ $log->user?->name ?? 'System' }}</td>
                    <td class="px-4 py-3 uppercase text-[11px] font-semibold text-[#0066cc]">{{ $log->action }}</td>
                    <td class="px-4 py-3 text-slate-600">{{ $log->description }}</td>
                    <td class="px-4 py-3 text-slate-500">{{ $log->ip_address }}</td>
                    <td class="px-4 py-3 text-slate-500">{{ $log->created_at->format('d M Y, h:i A') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $logs->links() }}
</div>
@endsection
