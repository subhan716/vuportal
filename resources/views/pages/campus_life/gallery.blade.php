@extends('layouts.app')

@section('title', 'Campus Event Gallery - Computer Connection Institute VU Sialkot')

@section('hero')
    <x-page-hero title="Happenings at VUCCI" :lead="$events->total().' convocations, orientations, sports days, trips and workshops, with photographs from each.'" />
@endsection

@section('content')
    <x-section-nav group="campus" />

    <section class="shell section-space">
        <h2 class="sr-only">Events</h2>
        <ul class="grid gap-x-8 gap-y-12 sm:grid-cols-2 lg:grid-cols-3 lg:gap-y-16">
            @foreach ($events as $event)
                <li data-reveal="up" style="--i: {{ $loop->index % 3 }}" @class(['group relative', 'sm:col-span-2' => $loop->first])>
                    <div class="overflow-hidden bg-paper">
                        <x-photo :path="$event->coverPath()" alt="" :widths="[640, 1000]" :sizes="$loop->first ? '(min-width: 1024px) 870px, 100vw' : '(min-width: 1024px) 480px, (min-width: 640px) 50vw, 100vw'" :eager="$loop->first"
                                 :style="'object-position: '.(config('portal.photo_focus')[$event->coverPath()] ?? '50%').' 50%'"
                                 @class(['zoom w-full object-cover', 'aspect-[3/2]', 'lg:aspect-auto lg:h-[26rem]' => $loop->iteration <= 2]) />
                    </div>
                    <h3 class="mt-4 font-display text-2xl leading-tight font-medium tracking-[-0.03em] text-ink transition-colors group-hover:text-vu">
                        <a href="{{ route('campus.event', $event->slug) }}" class="after:absolute after:inset-0">{{ $event->title }}</a>
                    </h3>
                    @if ($event->subtitle && $event->subtitle !== $event->title)
                        <p class="mt-1.5 text-base text-prose">{{ $event->subtitle }}</p>
                    @endif
                    <p class="mt-1.5 text-[15px] text-prose">{{ $event->photos_count }} {{ Str::plural('photo', $event->photos_count) }}</p>
                </li>
            @endforeach
        </ul>
        <div class="mt-16">{{ $events->links('vendor.pagination.site') }}</div>
    </section>

    @include('partials.page-notices')
@endsection
