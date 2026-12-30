<section class="panel overflow-hidden lg:col-span-12" aria-labelledby="content-heading">
    <h2 id="content-heading" class="px-5 pt-5 pb-4 font-semibold">Published on the website</h2>
    <ul class="grid grid-cols-1 gap-px border-t border-line bg-line sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($content as $type)
            <li class="flex items-center gap-3 bg-white py-4 pr-3 pl-5">
                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-md bg-accent-soft text-accent"><x-admin.icon :name="$type['icon']" /></span>
                <div class="min-w-0 flex-1">
                    <p class="flex items-baseline gap-2"><span class="text-xl font-semibold">{{ number_format($type['published']) }}</span>@if ($type['hidden'])<span class="text-muted">{{ $type['hidden'] }} hidden</span>@endif</p>
                    <a href="{{ $type['index'] }}" class="font-medium hover:text-accent hover:underline">{{ $type['label'] }}</a>
                </div>
                <a href="{{ $type['create'] }}" class="grid h-10 w-10 shrink-0 place-items-center rounded-md text-muted hover:bg-accent-soft hover:text-accent" aria-label="Add to {{ Str::lower($type['label']) }}"><x-admin.icon name="plus" /></a>
            </li>
        @endforeach
    </ul>
</section>
