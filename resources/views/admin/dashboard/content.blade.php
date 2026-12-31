<section class="dash-card p-5 md:col-span-12" aria-labelledby="content-heading">
    <h2 id="content-heading" class="font-semibold">Published on the website</h2>
    <ul class="mt-3 grid grid-cols-2 gap-2 sm:grid-cols-4 xl:grid-cols-8">
        @foreach ($content as $type)
            <li>
                <a href="{{ $type['index'] }}" class="flex h-full flex-col rounded-xl bg-canvas p-3 transition-colors hover:bg-accent-soft hover:text-accent">
                    <span class="flex items-center justify-between"><span class="text-xl font-bold">{{ number_format($type['published']) }}</span><x-admin.icon :name="$type['icon']" class="text-accent" /></span>
                    <span class="text-[0.8125rem] leading-snug tracking-tight">{{ $type['label'] }}</span>
                    @if ($type['hidden'])
                        <span class="text-xs text-muted">{{ $type['hidden'] }} hidden</span>
                    @endif
                </a>
            </li>
        @endforeach
    </ul>
</section>
