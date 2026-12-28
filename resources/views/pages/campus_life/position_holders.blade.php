@extends('layouts.app')

@section('title', $labels->text('positions_seo_title'))
@section('description', $labels->text('positions_seo_description'))

@section('hero')
    <x-page-hero :title="$labels->text('positions_title')" :lead="$labels->text('positions_lead')" :photo="$labels->text('positions_photo')" :alt="$labels->text('positions_photo_alt')" :focus="$labels->text('positions_photo_position').'%'" />
@endsection

@section('content')
    <x-section-nav group="achievements" />

    <div class="shell section-space">
        @foreach ($achievers->groupBy(fn ($item): string => $item->convocation_group ?: 'Convocation') as $convocation => $items)
            <section class="border-t border-rule py-10 first:border-t-0 first:pt-0 lg:py-14">
                <h2 class="font-display text-[clamp(1.75rem,1.4rem+1.6vw,2.75rem)] leading-tight font-medium tracking-[-0.035em] text-ink">{{ Str::ucfirst($convocation) }}</h2>
                <ul class="mt-8 grid gap-x-10 gap-y-8 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($items as $item)
                        <li data-reveal="up" style="--i: {{ $loop->index % 3 }}" class="group flex gap-5">
                            @if ($item->image_path)
                                <div class="h-32 w-28 shrink-0 overflow-hidden bg-paper">
                                    <x-photo :path="$item->image_path" :alt="'Portrait of '.$item->name" :widths="[320]" sizes="140px" class="zoom -mt-1.5 h-[calc(100%+12px)] w-full object-cover" :style="'object-position: '.$item->photo_focus.'% 50%'" />
                                </div>
                            @endif
                            <div>
                                <h3 class="font-display text-xl leading-tight font-medium tracking-[-0.02em] text-ink">{{ $item->name }}</h3>
                                @if ($item->degree)
                                    <p class="mt-1.5 text-base leading-snug text-prose">{{ $item->degree }}</p>
                                @endif
                                @if ($item->cgpa)
                                    <p class="mt-2 text-base text-prose"><span class="font-display text-xl font-medium text-ink tabular-nums">{{ $item->cgpa }}</span> {{ $labels->text('label_cgpa') }}</p>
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
