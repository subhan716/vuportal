@extends('layouts.app')

@section('title', 'Gold Medalists - Computer Connection Institute VU Sialkot')

@section('hero')
    <x-page-hero title="Gold medalists" lead="CCI students who were awarded gold medals at Virtual University convocations." photo="images/events/11th-convocation-18/03.jpg" alt="Graduates throwing their caps in the air at the 11th Convocation" />
@endsection

@section('content')
    <x-section-nav group="achievements" />

    <div class="shell section-space">
        @foreach ($achievers->groupBy(fn ($item): string => $item->position_title ?: $item->convocation_group ?: 'Convocation') as $convocation => $items)
            <section class="grid gap-8 border-t border-rule py-10 first:border-t-0 first:pt-0 lg:grid-cols-12 lg:gap-x-10 lg:py-16">
                <h2 class="font-display text-[clamp(2.25rem,1.6rem+2.6vw,4rem)] leading-none font-medium tracking-[-0.045em] text-ink lg:sticky lg:top-32 lg:col-span-4 lg:self-start">
                    {{ Str::before($convocation, ' ') }}
                    @if (str_contains($convocation, ' '))
                        <span class="block text-[0.5em] leading-tight tracking-[-0.03em] text-prose">{{ Str::after($convocation, ' ') }}</span>
                    @endif
                </h2>
                <ul class="grid grid-cols-2 gap-x-4 gap-y-10 sm:gap-x-8 lg:col-span-8">
                    @foreach ($items as $item)
                        @php($wide = $loop->last && $loop->odd)
                        <li data-reveal="up" style="--i: {{ $loop->index % 2 }}" @class(['group', 'col-span-2 grid grid-cols-2 items-end gap-x-4 sm:gap-x-8' => $wide])>
                            @if ($item->image_path)
                                <div class="overflow-hidden bg-paper">
                                    <x-photo :path="$item->image_path" :alt="'Portrait of '.$item->name" :widths="[640, 1024]" sizes="(min-width: 640px) 480px, 100vw" class="zoom aspect-[5/4] w-full object-cover"
                                             :style="'object-position: '.(config('portal.photo_focus')[$item->image_path] ?? '50%').' 15%'" />
                                </div>
                            @endif
                            <div class="mt-4 border-t border-gold pt-4">
                                <h3 class="font-display text-xl leading-tight font-medium tracking-[-0.03em] text-ink sm:text-2xl">{{ $item->name }}</h3>
                                @if ($item->degree)
                                    <p class="mt-1.5 text-base text-prose">{{ $item->degree }}</p>
                                @endif
                                @if ($item->cgpa)
                                    <p class="mt-3 text-base text-prose"><span class="font-display text-3xl font-medium tracking-[-0.03em] text-ink tabular-nums">{{ trim(Str::after($item->cgpa, 'CGPA:')) }}</span> CGPA</p>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endforeach
        {{ $achievers->links('vendor.pagination.site') }}
    </div>

    @include('partials.page-notices')
@endsection
