@extends('layouts.app')

@section('title', 'Faculty at CCI - Computer Connection Institute VU Sialkot')

@section('hero')
    <x-page-hero title="Faculty and staff" photo="images/events/faculty-trip-16/40.jpg" alt="CCI faculty and staff standing together in front of mountains on a faculty trip" />
@endsection

@section('content')
    <x-section-nav group="campus" />

    <section class="shell section-space">
        <h2 class="heading-section text-ink">Faculty at CCI</h2>
        <ul class="mt-10 border-b border-rule text-base lg:mt-14">
            @foreach ($members as $member)
                <li class="grid grid-cols-2 gap-x-8 gap-y-4 border-t border-rule py-6 lg:grid-cols-12 lg:items-baseline">
                    <div class="col-span-2 lg:col-span-4">
                        <h3 class="font-display text-[1.625rem] leading-tight font-medium tracking-[-0.03em] text-ink">{{ $member->name }}</h3>
                        <p class="mt-1.5 text-prose">{{ $member->designation }}</p>
                    </div>
                    <dl class="contents">
                        <div class="lg:col-span-2">
                            <dt class="text-[15px] text-prose">Qualification</dt>
                            <dd class="font-medium text-ink">{{ $member->qualification ?: 'Not listed' }}</dd>
                        </div>
                        <div class="lg:col-span-3">
                            <dt class="text-[15px] text-prose">Area</dt>
                            <dd class="font-medium text-ink">{{ $member->department ?: 'Not listed' }}</dd>
                        </div>
                        @if ($member->email)
                            <div class="col-span-2 lg:col-span-3">
                                <dt class="text-[15px] text-prose">Email</dt>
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
