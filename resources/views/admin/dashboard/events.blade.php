<section class="panel p-5 lg:col-span-12" aria-labelledby="events-heading">
    <div class="flex items-center justify-between gap-4">
        <h2 id="events-heading" class="font-semibold">First on the events page</h2>
        <a href="{{ route('admin.events.index') }}" class="font-medium text-accent hover:underline">All events</a>
    </div>
    <ul class="mt-4 grid grid-cols-2 gap-4 lg:grid-cols-4">
        @foreach ($events as $event)
            <li>
                <a href="{{ route('admin.events.edit', $event) }}" class="group block">
                    @if ($event->coverPath())
                        <x-photo :path="$event->coverPath()" alt="" :widths="[480]" sizes="(min-width: 64rem) 18rem, 45vw" class="aspect-[3/2] w-full rounded-md bg-canvas object-cover transition-opacity group-hover:opacity-85" style="{{ $event->coverPosition() }}" />
                    @else
                        <span class="grid aspect-[3/2] w-full place-items-center rounded-md bg-canvas text-muted"><x-admin.icon name="image" class="h-6 w-6" /></span>
                    @endif
                    <span class="mt-2 line-clamp-2 font-medium group-hover:text-accent group-hover:underline">{{ $event->title }}</span>
                    <span class="text-muted">{{ $event->photos_count }} {{ Str::plural('photo', $event->photos_count) }}</span>
                </a>
            </li>
        @endforeach
    </ul>
</section>
