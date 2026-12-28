@extends('layouts.app')

@section('title', $labels->text('medalists_seo_title'))
@section('description', $labels->text('medalists_seo_description'))

@section('hero')
    <x-page-hero :title="$labels->text('medalists_title')" :lead="$labels->text('medalists_lead')" :photo="$labels->text('medalists_photo')" :alt="$labels->text('medalists_photo_alt')" :focus="$labels->text('medalists_photo_position').'%'" />
@endsection

@section('content')
    <x-section-nav group="achievements" />

    <div class="shell section-space">
        @foreach ($achievers->groupBy(fn ($item): string => $item->convocation_group ?: 'Convocation') as $convocation => $items)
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
                                             :style="'object-position: '.$item->photo_focus.'% 15%'" />
                                </div>
                            @endif
                            <div class="mt-4 border-t border-gold pt-4">
                                <h3 class="font-display text-xl leading-tight font-medium tracking-[-0.03em] text-ink sm:text-2xl">{{ $item->name }}</h3>
                                @if ($item->degree)
                                    <p class="mt-1.5 text-base text-prose">{{ $item->degree }}</p>
                                @endif
                                @if ($item->cgpa)
                                    <p class="mt-3 text-base text-prose"><span class="font-display text-3xl font-medium tracking-[-0.03em] text-ink tabular-nums">{{ $item->cgpa }}</span> {{ $labels->text('label_cgpa') }}</p>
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
