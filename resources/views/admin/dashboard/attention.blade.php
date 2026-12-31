<section @class(['dash-card min-w-0 p-5', 'md:col-span-4' => $inquiries !== null, 'md:col-span-6' => $inquiries === null]) aria-labelledby="attention-heading">
    <h2 id="attention-heading" class="flex items-center gap-2 font-semibold">Needs attention @if ($attention)<span class="rounded-full bg-amber-100 px-2 text-xs leading-5 text-amber-900">{{ count($attention) }}</span>@endif</h2>
    @if ($attention === [])
        <p class="mt-3 flex items-center gap-2 rounded-xl bg-emerald-50 p-3 text-emerald-900"><x-admin.icon name="check" /> Nothing needs your attention.</p>
    @endif
    @foreach (array_chunk($attention, 4) as $tasks)
        @if ($loop->index === 1)
            <details><summary class="inline-flex min-h-9 list-none items-center font-medium text-accent hover:underline">Show {{ count($attention) - 4 }} more</summary>
        @endif
        <ul @class(['mt-2' => $loop->first])>
            @foreach ($tasks as $task)
                <li>
                    <a href="{{ $task['url'] }}" class="group flex items-center gap-3 py-2">
                        <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-amber-100 text-amber-800"><x-admin.icon name="alert" class="h-4 w-4" /></span>
                        <span class="min-w-0"><span class="line-clamp-2 leading-snug">{{ $task['text'] }}</span><span class="text-xs font-medium text-accent group-hover:underline">{{ $task['action'] }}</span></span>
                    </a>
                </li>
            @endforeach
        </ul>
        @if ($loop->last && $loop->index > 0)
            </details>
        @endif
    @endforeach
</section>
