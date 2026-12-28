@extends('layouts.app')

@section('title', $about->text('affiliations_seo_title'))
@section('description', $about->text('affiliations_seo_description'))

@section('hero')
    <x-page-hero :title="$about->text('affiliations_title')" :lead="$about->text('affiliations_lead')" />
@endsection

@section('content')
    <x-section-nav group="about" />

    <div class="shell section-space">
        <div class="border-b border-rule">
            @foreach ($about->affiliations() as ['name' => $name, 'description' => $description])
                <section class="grid gap-x-10 gap-y-3 border-t border-rule py-8 lg:grid-cols-12 lg:py-12">
                    <h2 class="font-display text-[clamp(1.5rem,1.3rem+0.8vw,2rem)] leading-tight font-medium tracking-[-0.03em] text-balance text-ink lg:col-span-5">{{ $name }}</h2>
                    <p class="max-w-[62ch] text-lg leading-[1.7] justified text-prose lg:col-span-7">{{ $loop->first ? App\Services\Highlight::first($description) : $description }}</p>
                </section>
            @endforeach
        </div>
    </div>

    @include('partials.page-notices')
@endsection
