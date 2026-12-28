@extends('layouts.app')

@section('title', $labels->text('faculty_seo_title'))
@section('description', $labels->text('faculty_seo_description'))

@section('hero')
    <x-page-hero :title="$labels->text('faculty_title')" :photo="$labels->text('faculty_photo')" :alt="$labels->text('faculty_photo_alt')" :focus="$labels->text('faculty_photo_position').'%'" />
@endsection

@section('content')
    <x-section-nav group="campus" />

    <section class="shell section-space">
        <h2 class="heading-section text-ink">{{ $labels->text('faculty_list_title') }}</h2>
        <ul class="mt-10 border-b border-rule text-base lg:mt-14">
            @foreach ($members as $member)
                <li class="grid grid-cols-2 gap-x-8 gap-y-4 border-t border-rule py-6 lg:grid-cols-12 lg:items-baseline">
                    <div class="col-span-2 lg:col-span-4">
                        <h3 class="font-display text-[1.625rem] leading-tight font-medium tracking-[-0.03em] text-ink">{{ $member->name }}</h3>
                        <p class="mt-1.5 text-prose">{{ $member->designation }}</p>
                    </div>
                    <dl class="contents">
                        <div class="lg:col-span-2">
                            <dt class="text-[15px] text-prose">{{ $labels->text('faculty_qualification_label') }}</dt>
                            <dd class="font-medium text-ink">{{ $member->qualification ?: $labels->text('faculty_missing') }}</dd>
                        </div>
                        <div class="lg:col-span-3">
                            <dt class="text-[15px] text-prose">{{ $labels->text('faculty_area_label') }}</dt>
                            <dd class="font-medium text-ink">{{ $member->department ?: $labels->text('faculty_missing') }}</dd>
                        </div>
                        @if ($member->email)
                            <div class="col-span-2 lg:col-span-3">
                                <dt class="text-[15px] text-prose">{{ $labels->text('label_email') }}</dt>
                                <dd class="font-medium"><a href="mailto:{{ $member->email }}" class="text-link text-vu">{{ $member->email }}</a></dd>
                            </div>
                        @endif
                    </dl>
                </li>
            @endforeach
        </ul>
    </section>

    @include('partials.page-notices')
@endsection
