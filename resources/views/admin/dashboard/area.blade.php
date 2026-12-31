{{-- A number over time as a smooth line, with a table of the same numbers. "columns" holds one entry per day or month,
     "step" is the number between two lines and "unit" says what is counted. "kinds", if any, splits each number. --}}
@php($top = max(4, (int) ceil(max(array_column($columns, 'count')) / $step) * $step))
@php($curve = \App\Services\ChartCurve::through(array_column($columns, 'count'), $top))
@php($half = count($columns) / 2)
{{-- With many points, only every fifth has its name below. --}}
@php($every = count($columns) > 14 ? 5 : ($sparse ?? 1))
@php($shownPeriod = null)
<div class="relative mt-5 h-44 pl-7">
    <div aria-hidden="true" class="absolute inset-0 flex flex-col-reverse justify-between">
        @foreach (range(0, $top, $step) as $value)
            <span class="relative block h-0 border-t border-line/70"><span class="absolute -top-2.5 left-0 bg-surface pr-2 text-xs leading-5 text-muted tabular-nums">{{ $value }}</span></span>
        @endforeach
    </div>
    <div class="absolute inset-y-0 right-0 left-7">
        <svg data-chart aria-hidden="true" viewBox="0 0 1000 100" preserveAspectRatio="none" class="absolute inset-0 h-full w-full overflow-visible">
            <defs><linearGradient id="{{ $id }}-fill" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="var(--series)" stop-opacity="0.35" /><stop offset="1" stop-color="var(--series)" stop-opacity="0.02" /></linearGradient></defs>
            <g class="chart-bar">
                <path d="{{ $curve['area'] }}" fill="url(#{{ $id }}-fill)" />
                <path d="{{ $curve['line'] }}" fill="none" stroke="var(--series)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke" />
            </g>
        </svg>
        <ol class="absolute inset-0 flex">
            @foreach ($columns as $column)
                <li tabindex="0" aria-label="{{ $column['label'] }}: {{ $column['count'] }} {{ Str::plural($unit, $column['count']) }}" class="group relative flex-1 outline-none">
                    <span aria-hidden="true" class="absolute inset-y-0 left-1/2 border-l border-dashed border-(--series) opacity-0 group-hover:opacity-60 group-focus:opacity-60"></span>
                    <span aria-hidden="true" class="absolute left-1/2 h-3 w-3 -translate-x-1/2 translate-y-1/2 rounded-full bg-(--series) ring-2 ring-surface {{ $loop->last ? '' : 'opacity-0' }} group-hover:opacity-100 group-focus:opacity-100" style="bottom: {{ round($column['count'] / $top * 100, 1) }}%"></span>
                    <span aria-hidden="true" class="pointer-events-none invisible absolute top-0 z-10 {{ isset($kinds) ? 'w-36' : 'w-32' }} rounded-lg bg-tip p-3 text-xs text-white opacity-0 shadow-lg transition-opacity duration-150 group-hover:visible group-hover:opacity-100 group-focus:visible group-focus:opacity-100 {{ $loop->index < $half ? 'left-1/2 ml-3' : 'right-1/2 mr-3' }}">
                        <span class="block text-sm font-semibold">{{ $column['count'] }} {{ Str::plural($unit, $column['count']) }}</span>
                        <span class="block text-white/80">{{ $column['label'] }}</span>
                        @foreach ($kinds ?? [] as $kind => $label)
                            @if ($column['kinds'][$kind] ?? 0)
                                <span class="mt-1.5 flex justify-between gap-2"><span>{{ $label }}</span><span class="font-semibold">{{ $column['kinds'][$kind] }}</span></span>
                            @endif
                        @endforeach
                    </span>
                </li>
            @endforeach
        </ol>
    </div>
</div>
<ol aria-hidden="true" class="mt-2 flex min-h-8 pl-7 text-center text-[0.6875rem] leading-4 tracking-tight text-muted tabular-nums">
    @foreach ($columns as $column)
        @php([$name, $period] = explode(' ', $column['label'], 2))
        <li class="flex w-0 flex-1 flex-col items-center whitespace-nowrap">
            @if ($loop->remaining % $every === 0)
                <span>{{ $name }}</span>
                @if ($period !== $shownPeriod)
                    <span>{{ $period }}</span>
                @endif
                @php($shownPeriod = $period)
            @endif
        </li>
    @endforeach
</ol>

<details class="mt-1">
    <summary class="inline-flex min-h-9 list-none items-center font-medium text-accent hover:underline">Show as a table</summary>
    <div class="overflow-x-auto">
        <table class="mt-1 w-full text-right">
            <thead class="text-xs text-muted"><tr><th scope="col" class="py-1 text-left font-medium">{{ $heading }}</th>@foreach ($kinds ?? [] as $label)<th scope="col" class="py-1 pl-3 font-medium">{{ $label }}</th>@endforeach<th scope="col" class="py-1 pl-3 font-medium">{{ isset($kinds) ? 'All' : Str::ucfirst(Str::plural($unit)) }}</th></tr></thead>
            <tbody>
                @foreach ($columns as $column)
                    <tr class="border-t border-line"><th scope="row" class="py-1 text-left font-normal whitespace-nowrap">{{ $column['label'] }}</th>@foreach ($kinds ?? [] as $kind => $label)<td class="py-1 tabular-nums">{{ $column['kinds'][$kind] ?? 0 }}</td>@endforeach<td class="py-1 font-medium tabular-nums">{{ $column['count'] }}</td></tr>
                @endforeach
            </tbody>
        </table>
    </div>
</details>
