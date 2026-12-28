@extends('layouts.app')

@section('title', $about->text('policy_seo_title'))
@section('description', $about->text('policy_seo_description'))

@section('hero')
    <x-page-hero :title="$about->text('policy_title')" :lead="$about->text('policy_lead')" />
@endsection

@section('content')
    <x-section-nav group="about" />

    <section class="border-b border-rule bg-paper">
        <div class="shell grid gap-x-10 gap-y-8 py-12 lg:grid-cols-12 lg:py-16">
            <h2 class="font-display text-[clamp(1.75rem,1.4rem+1.6vw,2.75rem)] leading-tight font-medium tracking-[-0.035em] text-ink lg:col-span-4">{{ $about->text('policy_contacts_title') }}</h2>
            <div class="grid gap-8 md:grid-cols-3 lg:col-span-8">
                @foreach ([
                    [$contact['campuses'][0]['name'], $about->text('focal_railway_name'), $about->text('focal_railway_phone'), $about->text('focal_railway_email')],
                    [$contact['campuses'][1]['name'], $about->text('focal_shahabpura_name'), $about->text('focal_shahabpura_phone'), $about->text('focal_shahabpura_email')],
                    ['Virtual University', $about->text('policy_vu_name'), null, $about->text('policy_vu_email')],
                ] as [$place, $person, $phone, $email])
                    <div class="border-t-2 border-ink pt-4 text-base">
                        <h3 class="text-prose">{{ $place }}{{ $phone ? ' focal person' : '' }}</h3>
                        <p class="mt-1 font-display text-xl font-medium tracking-[-0.02em] text-ink">{{ $person }}</p>
                        @if ($phone)
                            <x-phones :numbers="App\Services\PhoneNumbers::parse($phone)" class="mt-1" link="inline-flex min-h-9 items-center font-medium text-ink transition-colors hover:text-vu hover:underline" />
                        @endif
                        <p><a href="mailto:{{ $email }}" class="inline-flex min-h-11 items-center font-medium wrap-anywhere text-vu hover:underline">{{ $email }}</a></p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <article class="shell section-space">
        <div class="max-w-[68ch] space-y-5 text-lg leading-[1.7] justified text-prose lg:ml-[33.333%] [&_h2]:pt-8 [&_h2]:text-left [&_h2]:font-display [&_h2]:text-[clamp(1.625rem,1.4rem+1vw,2.25rem)] [&_h2]:leading-tight [&_h2]:font-medium [&_h2]:tracking-[-0.03em] [&_h2]:text-ink [&_ol]:list-decimal [&_ol]:space-y-3 [&_ol]:pl-6 [&_strong]:font-semibold [&_strong]:text-ink [&_ol_ol]:mt-3 [&_ol_ol]:list-[lower-alpha] [&_ul]:list-disc [&_ul]:space-y-3 [&_ul]:pl-6 [&_blockquote]:space-y-4 [&_blockquote]:border-l-4 [&_blockquote]:border-gold [&_blockquote]:pl-5 [&_blockquote]:font-medium [&_blockquote]:text-ink [&_p_a]:font-semibold [&_p_a]:wrap-anywhere [&_p_a]:text-vu [&_p_a]:underline [&_p_a]:underline-offset-4">
            {{ App\Services\Highlight::first($about->formatted('policy_text')) }}

            <div class="flex flex-wrap items-center gap-x-8 gap-y-4 pt-8 text-base text-vu">
                <a href="{{ asset($about->text('policy_pdf')) }}" target="_blank" class="btn bg-ink text-white hover:bg-vu">{{ $about->text('policy_pdf_button') }} <x-arrow /></a>
                <span>{{ $about->text('policy_poster_label') }} <a href="{{ asset($about->text('policy_poster_1')) }}" target="_blank" class="text-link">{{ $about->text('policy_poster_page', [':number' => 1]) }}</a>, <a href="{{ asset($about->text('policy_poster_2')) }}" target="_blank" class="text-link">{{ $about->text('policy_poster_page', [':number' => 2]) }}</a></span>
            </div>
        </div>
    </article>

    @include('partials.page-notices')
@endsection
