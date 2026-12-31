{{-- Inquiries received per day or month. Every range is in the page, and its button shows it. --}}
<section data-ranges class="dash-card series-inquiries min-w-0 p-5 md:col-span-7" aria-labelledby="inquiry-chart-heading">
    <div class="flex flex-wrap items-center justify-between gap-x-4 gap-y-2">
        <h2 id="inquiry-chart-heading" class="font-semibold">Inquiries received</h2>
        <div role="group" aria-label="Time shown" class="flex rounded-full bg-canvas p-1">
            @foreach ($ranges as $key => $range)
                <button type="button" data-range="{{ $key }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}" class="min-h-8 rounded-full px-3 text-xs font-semibold text-muted aria-pressed:bg-accent-fill aria-pressed:text-white">{{ $range['name'] }}</button>
            @endforeach
        </div>
    </div>
    @foreach ($ranges as $key => $range)
        <div data-range-panel="{{ $key }}" @if (! $loop->first) hidden @endif>
            <p class="flex flex-wrap items-baseline gap-x-2 max-sm:mt-2">
                <span class="text-3xl font-bold tracking-tight">{{ number_format($range['total']) }}</span>
                <span class="text-muted">{{ $range['comparison'] }}</span>
            </p>
            @include('admin.dashboard.area', ['id' => "inquiries-{$key}", 'columns' => $range['columns'], 'step' => $range['step'], 'unit' => 'inquiry', 'heading' => $range['heading']])
        </div>
    @endforeach
</section>
