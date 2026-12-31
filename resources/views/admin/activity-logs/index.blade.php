@extends('admin.layouts.app')

@section('title', 'Activity log')
@section('page-title', 'Activity log')

@php($marks = ['added' => 'bg-emerald-100 text-emerald-900', 'changed' => 'bg-accent-soft text-accent', 'deleted' => 'bg-red-100 text-red-800', 'account' => 'bg-canvas text-muted'])
@php($kinds = [...array_column(\App\Models\ActivityLog::KINDS, 'label', 'key'), 'account' => 'Account'])

@section('content')
    <x-admin.banner title="Activity log" icon="history" tone="navy" class="mb-5">
        <p>What every admin added, changed or deleted, and when they signed in.</p>
    </x-admin.banner>
    <x-admin.list-tools :list="$list" :action="route('admin.activity-logs.index')" label="Search activity" />

    @if ($logs->isEmpty())
        <x-admin.list-empty :list="$list">No activity yet.</x-admin.list-empty>
    @else
        <div class="dash-card overflow-hidden">
            <table class="w-full table-fixed text-left">
                <thead class="border-b border-line text-xs text-muted max-md:sr-only">
                    <tr class="[&>th]:px-4 [&>th]:py-2.5 [&>th]:font-medium">
                        <th scope="col">Activity</th>
                        <th scope="col" class="w-28">Kind</th>
                        <th scope="col" class="w-44">Person</th>
                        <th scope="col" class="w-32">Date</th>
                        <th scope="col" class="w-24">Time</th>
                        <th scope="col" class="w-36 max-xl:hidden">IP address</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @foreach ($logs as $log)
                        @php($time = $log->localTime())
                        <tr class="hover:bg-canvas/60 max-md:flex max-md:flex-wrap max-md:items-center max-md:gap-x-2 max-md:gap-y-1 max-md:px-4 max-md:py-3 md:[&>td]:px-4 md:[&>td]:py-2.5">
                            <td class="wrap-anywhere max-md:w-full max-md:font-medium">{{ $log->description ?? Str::ucfirst(str_replace('_', ' ', $log->action)) }}</td>
                            <td><span class="inline-flex min-h-6 items-center rounded-full px-2.5 text-xs font-medium {{ $marks[$log->kind()] }}">{{ $kinds[$log->kind()] }}</span></td>
                            <td class="truncate text-muted">{{ $log->user?->name ?? 'System or deleted admin' }}</td>
                            <td class="whitespace-nowrap text-muted tabular-nums"><time datetime="{{ $log->created_at->toIso8601String() }}">{{ $time->format('j M Y') }}</time></td>
                            <td class="whitespace-nowrap text-muted tabular-nums">{{ $time->format('g:i A') }}</td>
                            <td class="truncate text-muted max-xl:hidden" title="{{ $log->ip_address }}">{{ $log->ip_address ?? '–' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
    <div class="mt-5">{{ $logs->links('vendor.pagination.admin') }}</div>
@endsection
