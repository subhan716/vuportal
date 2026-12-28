@php($layout = [
    ['lg:col-span-8', 'aspect-[3/2]', '800px'],
    ['lg:col-span-4 lg:self-end', 'aspect-[3/2] lg:aspect-[4/5]', '560px'],
    ['lg:col-span-4', 'aspect-[3/2] lg:aspect-[4/5]', '640px'],
    ['lg:col-span-8', 'aspect-[3/2] lg:aspect-[16/9]', '800px'],
    ['lg:col-span-6', 'aspect-[3/2]', '640px'],
    ['lg:col-span-6', 'aspect-[3/2]', '640px'],
])
<section id="campus-life" class="bg-paper">
    <div class="shell section-space">
        <div data-reveal="up" class="flex flex-wrap items-end justify-between gap-x-8 gap-y-6">
            <h2 class="heading-section max-w-[14ch] text-ink">{{ $content->text('events_title') }}</h2>
            <a href="{{ route('campus.gallery') }}" class="btn border border-ink text-ink hover:bg-ink hover:text-white">{{ $content->text('events_button', [':count' => $stats['events']]) }} <x-arrow /></a>
        </div>

        <div class="mt-12 grid gap-x-8 gap-y-12 sm:grid-cols-2 lg:mt-20 lg:grid-cols-12 lg:gap-x-10 lg:gap-y-20">
            @foreach ($events->take(6) as $event)
                <article data-reveal="image" class="group relative {{ $layout[$loop->index][0] }} {{ $loop->first ? 'sm:col-span-2' : '' }}">
                    <div class="reveal-frame overflow-hidden">
                        <x-photo :path="$event->coverPath()" alt="" :widths="[640, 1000, 1429]" sizes="(min-width: 1024px) {{ $layout[$loop->index][2] }}, 100vw" class="zoom w-full object-cover {{ $layout[$loop->index][1] }}" :style="$event->coverPosition()" />
                    </div>
                    <h3 @class(['mt-5 font-display leading-tight font-medium tracking-[-0.03em] text-ink transition-colors group-hover:text-vu', 'text-[clamp(1.625rem,1.3rem+1.4vw,2.5rem)]' => $loop->first, 'text-2xl' => ! $loop->first])>
                        <a href="{{ route('campus.event', $event->slug) }}" class="after:absolute after:inset-0">{{ $event->subtitle ?: $event->title }}</a>
                    </h3>
                    <x-event-when :event="$event" :labels="$labels" class="mt-2" />
                    <p class="mt-2 max-w-[60ch] text-base text-prose justified">{{ $event->summary($loop->first ? 200 : 160) }}</p>
                </article>
            @endforeach
        </div>

        @if ($events->count() > 6)
            <h3 class="mt-20 font-display text-2xl font-medium tracking-[-0.02em] text-ink lg:mt-28">{{ $content->text('earlier_events_title') }}</h3>
            <ul data-reveal="up" class="mt-5 grid gap-x-10 border-b border-rule sm:grid-cols-2">
                @foreach ($events->slice(6) as $event)
                    <li class="border-t border-rule">
                        <a href="{{ route('campus.event', $event->slug) }}" class="flex min-h-16 items-center justify-between gap-4 py-3 text-base font-medium text-ink transition-colors hover:text-vu">{{ $event->subtitle ?: $event->title }} <x-arrow /></a>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</section>
