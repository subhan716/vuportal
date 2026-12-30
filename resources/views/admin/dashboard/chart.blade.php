{{-- Actions per day as stacked columns, one color for each kind --}}
@php($kinds = array_replace(array_fill_keys(['changed', 'added', 'deleted', 'account'], ''), array_column(\App\Models\ActivityLog::KINDS, 'label', 'key')))
@php($total = array_sum(array_column($days, 'count')))
@php($top = max(4, (int) ceil(max(array_column($days, 'count')) / $step) * $step))
<section @class(['panel flex flex-col p-5', 'lg:col-span-8' => $content, 'lg:col-span-7' => ! $content]) aria-labelledby="chart-heading">
    <div class="flex flex-wrap items-start justify-between gap-x-6 gap-y-3">
        <div>
            <h2 id="chart-heading" class="font-semibold">{{ auth()->user()->role === 'super_admin' ? 'Admin activity' : 'Your activity' }}</h2>
            <p class="text-muted">{{ number_format($total) }} {{ Str::plural('action', $total) }} in the last 14 days</p>
        </div>
        <ul class="flex flex-wrap gap-x-4 gap-y-1">
            @foreach ($kinds as $kind => $label)
                <li class="flex items-center gap-1.5 text-muted"><span class="kind-{{ $kind }} kind-fill h-2.5 w-2.5 rounded-xs"></span>{{ $label }}</li>
            @endforeach
        </ul>
    </div>

    <div class="relative mt-6 min-h-52 flex-1 pl-7">
        <div aria-hidden="true" class="absolute inset-0 flex flex-col-reverse justify-between">
            @foreach (range(0, $top, $step) as $value)
                <span class="relative block h-0 border-t border-line"><span class="absolute -top-2.5 left-0 bg-white pr-2 text-xs leading-5 text-muted tabular-nums">{{ $value }}</span></span>
            @endforeach
        </div>
        <ol data-chart class="chart-columns absolute inset-y-0 right-0 left-7 flex">
            @foreach ($days as $day)
                <li tabindex="0" aria-label="{{ $day['label'] }}: {{ $day['count'] }} {{ Str::plural('action', $day['count']) }}" class="group flex flex-1 items-end sm:relative justify-center rounded-t transition-colors hover:bg-canvas/80 focus:bg-canvas/80">
                    @if ($day['count'])
                        <span class="chart-column flex w-3/5 max-w-6 flex-col-reverse gap-0.5 overflow-hidden rounded-t" style="--place: {{ $loop->index }}; height: {{ round($day['count'] / $top * 100, 1) }}%">
                            @foreach ($kinds as $kind => $label)
                                @if ($day['kinds'][$kind] ?? 0)
                                    <span class="kind-{{ $kind }} kind-fill min-h-0.5" style="flex: {{ $day['kinds'][$kind] }} 1 0"></span>
                                @endif
                            @endforeach
                        </span>
                    @endif
                    <span aria-hidden="true" class="pointer-events-none invisible absolute top-0 z-10 w-48 rounded-md bg-ink p-3 text-xs text-white opacity-0 shadow-lg transition-[opacity,translate,visibility] duration-150 group-hover:visible group-hover:translate-x-0 group-hover:opacity-100 group-focus:visible group-focus:translate-x-0 group-focus:opacity-100 {{ $loop->index < 7 ? '-translate-x-1.5 max-sm:right-0 sm:left-full sm:ml-1' : 'translate-x-1.5 max-sm:left-0 sm:right-full sm:mr-1' }}">
                        <span class="flex justify-between font-semibold"><span>{{ $day['label'] }}</span><span>{{ $day['count'] }}</span></span>
                        @foreach ($kinds as $kind => $label)
                            @if ($day['kinds'][$kind] ?? 0)
                                <span class="mt-1.5 flex items-center gap-1.5"><span class="kind-{{ $kind }} kind-fill h-2 w-2 rounded-xs ring-1 ring-white/40"></span><span class="flex-1">{{ $label }}</span>{{ $day['kinds'][$kind] }}</span>
                            @endif
                        @endforeach
                    </span>
                </li>
            @endforeach
        </ol>
    </div>
    <ol aria-hidden="true" class="mt-2 flex pl-7 text-center text-xs text-muted tabular-nums">
        @foreach ($days as $day)
            <li class="flex-1">{{ Str::before($day['label'], ' ') }}@if ($loop->first || Str::startsWith($day['label'], '1 '))<br>{{ Str::after($day['label'], ' ') }}@endif</li>
        @endforeach
    </ol>

    <details class="mt-1">
        <summary class="inline-flex min-h-9 list-none items-center font-medium text-accent hover:underline">Show as a table</summary>
        <div class="overflow-x-auto">
            <table class="mt-1 w-full text-right">
                <thead class="text-xs text-muted"><tr><th scope="col" class="py-1 text-left font-medium">Day</th>@foreach ($kinds as $label)<th scope="col" class="py-1 pl-3 font-medium">{{ $label }}</th>@endforeach<th scope="col" class="py-1 pl-3 font-medium">All</th></tr></thead>
                <tbody>
                    @foreach ($days as $day)
                        <tr class="border-t border-line"><th scope="row" class="py-1 text-left font-normal whitespace-nowrap">{{ $day['label'] }}</th>@foreach ($kinds as $kind => $label)<td class="py-1 tabular-nums">{{ $day['kinds'][$kind] ?? 0 }}</td>@endforeach<td class="py-1 font-medium tabular-nums">{{ $day['count'] }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </details>
</section>
