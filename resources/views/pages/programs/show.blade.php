@extends('layouts.app')

@section('title', $labels->text('course_seo_title', [':course' => $course->title]))
@section('description', $labels->summary('course_seo_description', [':course' => $course->title, ':summary' => (string) $course->overview]))
@section('image', asset($course->image_path ?: 'data1/images/slider01.jpg'))

@push('markup')
    {{ $markup->breadcrumbs([$course->title => route('programs.show', $course->slug, false)]) }}
@endpush

@section('hero')
    <x-page-hero :title="$course->title" :lead="$labels->text('course_lead')" />
@endsection

@section('content')
    <div class="shell section-space grid gap-x-10 gap-y-10 lg:grid-cols-12">
        <div class="lg:col-span-4">
            <div class="flex items-start gap-6 lg:sticky lg:top-32 lg:block">
                @if ($course->image_path)
                    <img src="{{ asset($course->image_path) }}" alt="" width="300" height="250" class="h-auto w-36 shrink-0 border border-rule sm:w-56 lg:w-[300px]">
                @endif
                @if ($course->duration)
                    <dl class="max-w-[300px] flex-1 border-t border-gold pt-4 lg:mt-8">
                        <dt class="text-base text-prose">{{ $labels->text('course_duration_label') }}</dt>
                        <dd class="mt-1 font-display text-3xl leading-tight font-medium tracking-[-0.03em] text-ink">{{ $course->duration }}</dd>
                    </dl>
                @endif
            </div>
        </div>

        <div class="space-y-14 lg:col-span-8 lg:space-y-20">
            @if ($course->overview)
                <section>
                    <h2 class="font-display text-2xl font-medium tracking-[-0.03em] text-ink">{{ $labels->text('course_overview_title') }}</h2>
                    <p class="mt-4 font-display text-[clamp(1.25rem,1.05rem+0.9vw,1.75rem)] leading-[1.45] tracking-[-0.02em] text-prose justified">{{ App\Services\Highlight::first($course->overview) }}</p>
                </section>
            @endif

            @if ($course->modules->isNotEmpty())
                <section data-outline>
                    <div class="flex flex-wrap items-baseline justify-between gap-x-6 gap-y-2">
                        <h2 class="font-display text-[clamp(1.75rem,1.4rem+1.6vw,2.75rem)] leading-tight font-medium tracking-[-0.035em] text-ink">{{ $labels->text('course_outline_title') }}</h2>
                        @if ($course->modules->count() > 1)
                            <button type="button" data-outline-toggle data-open-text="{{ $labels->text('label_open_all') }}" data-close-text="{{ $labels->text('label_close_all') }}" class="min-h-11 cursor-pointer text-base text-vu"><span class="text-link">{{ $labels->text('label_open_all') }}</span></button>
                        @endif
                    </div>
                    <div class="mt-6 border-b border-rule lg:mt-8">
                        @foreach ($course->modules as $module)
                            <details class="outline-module border-t border-rule" @if ($loop->first) open @endif>
                                <summary class="group flex min-h-18 cursor-pointer list-none items-center justify-between gap-6 py-4">
                                    <h3 class="font-display text-[clamp(1.25rem,1.1rem+0.7vw,1.625rem)] leading-tight font-medium tracking-[-0.03em] text-ink transition-colors group-hover:text-vu">{{ $module->title }}</h3>
                                    <span class="flex shrink-0 items-center gap-5 text-base text-prose">
                                        <span>{{ $labels->count('label_topics', count($module->topics ?? [])) }}</span>
                                        <span class="outline-sign" aria-hidden="true"></span>
                                    </span>
                                </summary>
                                <ul @class([
                                    'list-disc space-y-2.5 pb-8 pl-5 text-base leading-relaxed text-prose marker:text-gold',
                                    'gap-x-12 sm:columns-2' => collect($module->topics)->count() > 3 && collect($module->topics)->every(fn (string $topic): bool => Str::length($topic) <= 70),
                                ])>
                                    @foreach ($module->topics ?? [] as $topic)
                                        <li class="break-inside-avoid">{{ $topic }}</li>
                                    @endforeach
                                </ul>
                            </details>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    </div>

    @if ($allCourses->count() > 1)
        <section class="on-ink bg-ink text-white">
            <div class="shell grid gap-x-10 gap-y-8 py-14 lg:grid-cols-12 lg:py-24">
                <h2 class="font-display text-[clamp(1.75rem,1.4rem+1.6vw,2.75rem)] leading-tight font-medium tracking-[-0.035em] lg:col-span-4">{{ $labels->text('course_other_title') }}</h2>
                <ul data-reveal="up" class="grid gap-x-10 sm:grid-cols-2 lg:col-span-8">
                    @foreach ($allCourses->where('slug', '!=', $slug) as $other)
                        <li class="border-t border-white/20">
                            <a href="{{ route('programs.show', $other->slug) }}" class="group flex min-h-16 items-center justify-between gap-4 py-3 transition-colors hover:text-gold">
                                <span class="font-display text-xl leading-tight font-medium tracking-[-0.02em]">{{ $other->title }}</span>
                                <span class="flex shrink-0 items-center gap-4 text-base text-mist">{{ $other->duration }} <x-arrow class="transition-transform group-hover:translate-x-1" /></span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    @include('partials.page-notices')
@endsection
