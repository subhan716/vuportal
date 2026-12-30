<dl class="grid grid-cols-2 gap-3 sm:gap-5 lg:col-span-12 lg:grid-cols-4">
    @foreach ($figures as $figure)
        @php($isUrgent = $figure['urgent'] ?? false)
        <div @class(['relative flex flex-col rounded-lg border p-4 transition-colors sm:p-5', 'border-accent bg-accent text-white hover:bg-[#004080]' => $isUrgent, 'border-line bg-white hover:border-accent' => ! $isUrgent])>
            <dt class="flex items-start justify-between gap-2 font-medium">
                <a href="{{ $figure['url'] }}" class="after:absolute after:inset-0 after:rounded-lg">{{ $figure['label'] }}</a>
                <span @class(['grid h-9 w-9 shrink-0 place-items-center rounded-md max-sm:hidden', 'bg-white/15' => $isUrgent, 'bg-accent-soft text-accent' => ! $isUrgent])><x-admin.icon :name="$figure['icon']" /></span>
            </dt>
            <dd class="mt-2 text-3xl font-semibold tracking-tight">{{ $figure['value'] }}</dd>
            <dd @class(['mt-1 line-clamp-1', 'text-white/85' => $isUrgent, 'text-muted' => ! $isUrgent])>{{ $figure['note'] }}</dd>
        </div>
    @endforeach
</dl>
