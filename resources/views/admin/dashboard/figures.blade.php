<dl class="grid grid-cols-2 gap-4 md:col-span-12 md:grid-cols-4 lg:gap-5">
    @foreach ($figures as $figure)
        <div class="figure-card figure-{{ $loop->iteration }}">
            <dt class="font-medium"><a href="{{ $figure['url'] }}" class="after:absolute after:inset-0 after:rounded-2xl focus-visible:outline-none">{{ $figure['label'] }}</a></dt>
            <dd class="mt-1 text-3xl font-bold tracking-tight">{{ $figure['value'] }}</dd>
            <dd class="mt-1 line-clamp-1 text-white/90">{{ $figure['note'] }}</dd>
            <x-admin.icon :name="$figure['icon']" class="absolute -right-3 -bottom-4 h-24! w-24! text-white/15" />
        </div>
    @endforeach
</dl>
