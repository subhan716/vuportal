@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
    @php($busiest = max(1, ...array_column($days, 'count')))
    @php($peak = array_sum(array_column($days, 'count')) > 0 ? array_search($busiest, array_column($days, 'count'), true) : null)
    @php($largest = max(1, ...array_column($content, 'published') ?: [1]))
    <div class="space-y-6">
        <dl class="panel grid grid-cols-2 gap-px overflow-hidden bg-line lg:auto-cols-fr lg:grid-flow-col lg:grid-cols-none">
            @foreach ($figures as $figure)
                <div class="relative flex flex-col bg-white px-5 py-4 hover:bg-canvas/60">
                    <dt class="text-muted"><a href="{{ $figure['url'] }}" class="after:absolute after:inset-0">{{ $figure['label'] }}</a></dt>
                    <dd class="mt-1 text-3xl font-semibold tracking-tight">{{ number_format($figure['value']) }}</dd>
                </div>
            @endforeach
        </dl>

        <div class="grid items-start gap-6 xl:grid-cols-5">
            <div class="space-y-6 xl:col-span-3">
                @include('admin.dashboard.attention')

                <section class="panel" aria-labelledby="chart-heading">
                    <h2 id="chart-heading" class="px-5 pt-4 font-semibold">{{ auth()->user()->role === 'super_admin' ? 'Admin activity' : 'Your activity' }}, last 14 days</h2>
                    <div class="px-5 pt-8 pb-4">
                        <ol class="flex h-40 items-end border-b border-line">
                            @foreach ($days as $day)
                                <li tabindex="0" aria-label="{{ $day['label'] }}: {{ $day['count'] }}" class="group relative flex h-full flex-1 items-end justify-center">
                                    <span class="w-full max-w-6 rounded-t bg-accent group-hover:opacity-75 group-focus:opacity-75" style="height: {{ round($day['count'] / $busiest * 100, 1) }}%; margin-inline: 1px"></span>
                                    @if ($loop->index === $peak)
                                        <span aria-hidden="true" class="absolute -top-5 text-xs font-medium tabular-nums group-hover:hidden group-focus:hidden">{{ $day['count'] }}</span>
                                    @endif
                                    <span aria-hidden="true" class="pointer-events-none absolute top-0 z-10 hidden -translate-y-full rounded bg-ink px-2 py-1 text-xs whitespace-nowrap text-white group-hover:block group-focus:block {{ $loop->first ? 'left-0' : ($loop->last ? 'right-0' : '') }}"><strong>{{ $day['count'] }}</strong> {{ $day['label'] }}</span>
                                </li>
                            @endforeach
                        </ol>
                        <p aria-hidden="true" class="mt-1.5 flex justify-between text-xs text-muted"><span>{{ $days[0]['label'] }}</span><span>Today</span></p>
                        <details class="mt-2">
                            <summary class="inline-flex min-h-9 list-none items-center font-medium text-accent hover:underline">Show as a table</summary>
                            <table class="mt-1 w-full max-w-xs text-left">
                                <thead class="text-xs text-muted"><tr><th scope="col" class="py-1 font-medium">Day</th><th scope="col" class="py-1 text-right font-medium">Actions</th></tr></thead>
                                <tbody>
                                    @foreach ($days as $day)
                                        <tr class="border-t border-line"><th scope="row" class="py-1 font-normal">{{ $day['label'] }}</th><td class="py-1 text-right tabular-nums">{{ $day['count'] }}</td></tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </details>
                    </div>
                </section>

                @if ($content)
                    <section class="panel" aria-labelledby="content-heading">
                        <h2 id="content-heading" class="px-5 pt-4 pb-2 font-semibold">Published on the website</h2>
                        <ul class="px-5 pb-3">
                            @foreach ($content as $type)
                                <li class="grid grid-cols-[8rem_1fr_auto] items-center gap-3 py-1">
                                    <a href="{{ $type['index'] }}" class="flex min-h-9 items-center font-medium hover:text-accent hover:underline">{{ $type['label'] }}</a>
                                    <span class="flex items-center gap-2"><span class="h-2.5 rounded-r bg-accent" style="width: {{ round($type['published'] / $largest * 70, 1) }}%"></span><span class="whitespace-nowrap tabular-nums">{{ $type['published'] }}@if ($type['hidden'])<span class="text-muted">, {{ $type['hidden'] }} hidden</span>@endif</span></span>
                                    <a href="{{ $type['create'] }}" class="admin-btn w-9 px-0" aria-label="Add to {{ Str::lower($type['label']) }}"><x-admin.icon name="plus" class="h-4 w-4" /></a>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endif
            </div>

            <div class="space-y-6 xl:col-span-2">
                @include('admin.dashboard.inquiries')
                @include('admin.dashboard.activity')
            </div>
        </div>
    </div>
@endsection
