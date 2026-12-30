<div @class(['panel flex flex-col divide-y divide-line', 'lg:col-span-4' => $content, 'lg:col-span-12' => ! $content])>
    <section aria-labelledby="attention-heading" class="p-5">
        <h2 id="attention-heading" class="font-semibold">Needs attention</h2>
        @forelse ($attention as $task)
            <div class="mt-3 flex gap-3 rounded-md bg-amber-50 p-3">
                <x-admin.icon name="alert" class="mt-0.5 text-amber-700" />
                <div class="min-w-0">
                    <p class="wrap-anywhere">{{ $task['text'] }}</p>
                    <a href="{{ $task['url'] }}" class="inline-flex min-h-8 items-center font-medium text-accent hover:underline">{{ $task['action'] }}</a>
                </div>
            </div>
        @empty
            <p class="mt-3 flex items-center gap-2 rounded-md bg-emerald-50 p-3 text-emerald-900"><x-admin.icon name="check" /> Nothing needs your attention.</p>
        @endforelse
    </section>

    @if ($dates !== null)
        <section aria-labelledby="dates-heading" class="flex-1 p-5">
            <div class="flex items-center justify-between gap-4">
                <h2 id="dates-heading" class="font-semibold">Coming up</h2>
                <a href="{{ route('admin.important-dates.index') }}" class="font-medium text-accent hover:underline">All dates</a>
            </div>
            @forelse ($dates as $date)
                <a href="{{ $date['url'] }}" class="group mt-3 flex items-center gap-3">
                    <span class="grid h-12 w-12 shrink-0 place-content-center rounded-md bg-accent-soft text-center text-accent"><span class="text-lg leading-5 font-semibold">{{ $date['day'] }}</span><span class="text-xs leading-4 font-medium">{{ $date['month'] }}</span></span>
                    <span class="line-clamp-2 font-medium group-hover:text-accent group-hover:underline">{{ $date['title'] }}</span>
                </a>
            @empty
                <p class="mt-2 text-muted">Dates you add for admissions, exams and classes appear here and on the website.</p>
            @endforelse
        </section>
    @endif
</div>
