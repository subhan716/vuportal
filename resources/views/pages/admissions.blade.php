@extends('layouts.app')

@section('title', Str::squish($content->text('seo_title', [':session' => $session])))
@section('description', $content->text('seo_description'))

@section('hero')
<section class="on-ink mt-[72px] bg-ink text-white md:mt-[103px]">
    <div class="shell py-12 lg:py-16">
        <h1 class="font-display text-4xl leading-tight font-medium text-balance lg:text-[3.5rem]">{{ $session ? $content->text('open_title', [':session' => $session]) : $content->text('closed_title') }}</h1>
        <div class="my-6 h-px w-20 bg-gold"></div>
        <p class="max-w-[60ch] text-[17px] leading-relaxed justified text-slate-200">{{ App\Services\Highlight::first($content->text('intro')) }}</p>
    </div>
</section>
@endsection

@section('content')
<section id="apply" class="shell grid gap-12 py-12 lg:grid-cols-12 lg:gap-16 lg:py-20">
    <div class="lg:col-span-7">
        <h2 class="heading-section">{{ $content->text('apply_title') }}</h2>
        <p class="mt-4 text-[17px] leading-relaxed justified text-prose">{{ $content->text('apply_text') }}</p>
        <h3 class="mt-8 font-display text-2xl font-medium text-ink">{{ $content->text('requirements_title') }}</h3>
        <ul class="mt-3 border-b border-rule text-base text-ink">
            @foreach ($content->lines('requirements') as $requirement)
                <li class="border-t border-rule py-2.5">{{ $requirement }}</li>
            @endforeach
        </ul>
        <h3 class="mt-8 font-display text-2xl font-medium text-ink">{{ $content->text('waiting_title') }}</h3>
        <p class="mt-2 text-base leading-relaxed justified text-prose">{{ $content->text('waiting_text') }}</p>
        <p class="mt-6"><a href="{{ $content->text('procedure_url') }}" target="_blank" rel="noopener" class="text-link text-base">{{ $content->text('procedure_link') }}</a></p>
    </div>
    <div class="lg:col-span-5">
        <h2 id="dates" class="font-display text-2xl font-medium text-ink">{{ $content->text('dates_title') }}</h2>
        <div class="mt-4">@include('partials.important-dates')</div>
        <h2 class="mt-10 font-display text-2xl font-medium text-ink">{{ $content->text('join_title') }}</h2>
        <p class="mt-3 text-base leading-relaxed justified text-prose">{{ $content->text('join_text') }}</p>
        <ul class="justified mt-4 list-disc space-y-1.5 pl-5 text-base text-prose">
            @foreach ($content->lines('benefits') as $benefit)
                <li>{{ $benefit }}</li>
            @endforeach
        </ul>
    </div>
</section>

<section id="programs" class="border-y border-rule bg-paper">
    <div class="shell py-12 lg:py-20">
        <h2 class="heading-section">{{ $content->text('programs_title') }}</h2>
        <p class="mt-4 max-w-[65ch] text-[17px] leading-relaxed justified text-prose">{{ $content->text('programs_text') }}</p>
        <div class="mt-10">
            @foreach ($levels as $level)
                <div id="level-{{ $level->id }}" class="grid gap-4 border-t border-rule py-7 lg:grid-cols-12">
                    <div class="lg:col-span-3">
                        <h3 class="font-display text-2xl font-medium text-ink">{{ $level['name'] }}</h3>
                        @if ($level['url'])
                            <p class="mt-1"><a href="{{ $level['url'] }}" target="_blank" rel="noopener" class="text-link">{{ $content->text('level_link') }}</a></p>
                        @endif
                    </div>
                    <ul class="gap-x-10 text-base text-ink sm:columns-2 lg:col-span-9 lg:columns-3">
                        @foreach ($level->programLinks() as $program)
                            <li class="break-inside-avoid py-1">@if ($program['url'])<a href="{{ $program['url'] }}" target="_blank" rel="noopener" class="underline underline-offset-4 transition-colors hover:text-vu">{{ $program['name'] }}</a>@else{{ $program['name'] }}@endif</li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
            <div class="grid gap-4 border-y border-rule py-7 lg:grid-cols-12">
                <h3 class="font-display text-2xl font-medium text-ink lg:col-span-3">{{ $content->text('routes_title') }}</h3>
                <dl class="grid gap-x-10 gap-y-4 text-base sm:grid-cols-2 lg:col-span-9">
                    @foreach ($content->pairs('routes') as $route => $note)
                        <div><dt class="font-semibold text-ink">{{ $route }}</dt><dd class="text-prose">{{ $note }}</dd></div>
                    @endforeach
                </dl>
            </div>
        </div>
        <h3 class="mt-10 font-display text-2xl font-medium text-ink">{{ $content->text('posters_title') }}</h3>
        <ul class="mt-4 grid grid-cols-2 gap-5 sm:grid-cols-3 lg:grid-cols-5">
            @foreach ($faculties as $faculty)
                @continue(! $faculty->poster_path)
                <li>
                    <a href="{{ asset($faculty->poster_path) }}" target="_blank" class="group block text-base font-medium text-ink">
                        <x-photo :path="$faculty->poster_path" alt="" :widths="[400]" sizes="240px" class="mb-2 aspect-[3/4] w-full border border-rule object-cover object-top" />
                        <span class="group-hover:text-vu group-hover:underline">{{ $content->text('poster_label', [':faculty' => $faculty->name]) }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</section>

<section id="short-courses" class="shell py-12 lg:py-20">
    <h2 class="heading-section">{{ $content->text('short_courses_title') }}</h2>
    <dl class="mt-8 grid gap-x-16 md:grid-cols-2">
        @foreach ($content->pairs('short_courses') as $course => $duration)
            <div class="flex justify-between gap-4 border-t border-rule py-3 text-base"><dt class="font-medium text-ink">{{ $course }}</dt><dd class="text-prose">{{ $duration }}</dd></div>
        @endforeach
    </dl>
    <p class="mt-5"><a href="{{ route('home') }}#programs" class="text-link text-base">{{ $content->text('courses_link') }}</a></p>
</section>

<section id="checklist" class="border-t border-rule bg-paper">
    <div class="shell grid gap-12 py-12 lg:grid-cols-2 lg:gap-16 lg:py-20">
        <div>
            <h2 class="heading-section">{{ $content->text('checklist_title') }}</h2>
            <ol class="mt-6 list-decimal space-y-3 pl-6 text-base leading-relaxed justified text-ink">
                @foreach ($content->lines('checklist') as $item)
                    <li>{{ $item }}</li>
                @endforeach
            </ol>
            <h3 class="mt-8 font-display text-2xl font-medium text-ink">{{ $content->text('before_title') }}</h3>
            <ul class="justified mt-3 list-disc space-y-3 pl-5 text-base leading-relaxed text-prose">
                @foreach ($content->lines('before') as $item)
                    <li>{{ $item }}</li>
                @endforeach
            </ul>
            <p class="mt-6"><a href="{{ asset($content->text('checklist_photo')) }}" target="_blank" class="text-link text-base">{{ $content->text('checklist_link') }}</a></p>
        </div>
        <div>
            <h2 class="heading-section">{{ $content->text('transfer_title') }}</h2>
            <p class="mt-6 text-base leading-relaxed justified text-prose">{{ $content->text('transfer_text') }}</p>
            <ol class="mt-4 list-decimal space-y-3 pl-6 text-base leading-relaxed justified text-ink">
                @foreach ($content->lines('transfer_documents') as $item)
                    <li>{{ $item }}</li>
                @endforeach
            </ol>
            <ul class="justified mt-6 list-disc space-y-3 pl-5 text-base leading-relaxed text-prose">
                @foreach ($content->lines('transfer_rules') as $item)
                    <li>{{ $item }}</li>
                @endforeach
            </ul>
            <p class="mt-6"><a href="{{ $content->text('transfer_url') }}" target="_blank" rel="noopener" class="text-link text-base">{{ $content->text('transfer_link') }}</a></p>
        </div>
    </div>
</section>

<section class="shell py-12 lg:py-20">
    <h2 class="heading-section mb-8">{{ $content->text('offices_title') }}</h2>
    @include('partials.campus-contacts')
</section>
@endsection
