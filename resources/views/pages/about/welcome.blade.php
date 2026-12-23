@extends('layouts.app')

@section('title', 'Welcome Message - Computer Connection Institute VU Sialkot')

@section('hero')
    <x-page-hero title="Welcome, new students" photo="images/events/orientation-fall-2022-9/09.jpg" alt="An instructor teaching from the front of a lecture hall at the Fall 2022 orientation" />
@endsection

@section('content')
    <x-section-nav group="about" />

    <article class="shell section-space grid gap-x-10 gap-y-14 lg:grid-cols-12">
        <div class="space-y-6 text-lg leading-[1.75] text-prose lg:col-span-7">
            @foreach ($about->paragraphs('welcome_message') as $paragraph)
                @if ($loop->first)
                    <p class="font-display text-[clamp(1.375rem,1.1rem+1.2vw,1.875rem)] leading-[1.4] font-medium tracking-[-0.025em] text-ink">{!! Str::replaceFirst('Virtual University', '<a href="https://www.vu.edu.pk/" target="_blank" rel="noopener" class="text-link">Virtual University</a>', e($paragraph)) !!}</p>
                @else
                    <p>{{ $paragraph }}</p>
                @endif
            @endforeach
        </div>
        <div class="lg:col-span-4 lg:col-start-9">
            <h2 class="font-display text-2xl leading-tight font-medium tracking-[-0.03em] text-ink">At Orientation you will find out more about</h2>
            <ul class="mt-5 border-b border-rule text-lg font-medium text-ink">
                @foreach ($about->lines('welcome_topics') as $topic)
                    <li class="border-t border-rule py-3">{{ $topic }}</li>
                @endforeach
            </ul>
        </div>
    </article>

    @include('partials.page-notices')
@endsection
