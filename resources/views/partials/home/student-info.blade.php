<section id="student-info" class="border-t border-rule bg-white">
    <div class="shell grid gap-14 py-16 lg:grid-cols-12 lg:gap-x-10 lg:py-24">
        @if ($dates->isNotEmpty())
            <div data-reveal="up" class="lg:col-span-5">
                <h2 class="mb-5 font-display text-[1.75rem] font-medium tracking-[-0.03em] text-ink">Important dates</h2>
                @include('partials.important-dates')
            </div>
        @endif
        <div data-reveal="up" class="lg:col-span-4 lg:col-start-7">
            <h2 class="mb-4 font-display text-[1.75rem] font-medium tracking-[-0.03em] text-ink">For students</h2>
            <ul class="columns-2 gap-6 text-base">
                @foreach (config('portal.student_links') as $label => $url)
                    <li class="break-inside-avoid"><a href="{{ $url }}" target="_blank" rel="noopener" class="inline-block py-2 text-ink transition-colors hover:text-vu hover:underline">{{ $label }}</a></li>
                @endforeach
            </ul>
        </div>
        <div data-reveal="up" class="lg:col-span-2">
            <h2 class="mb-5 font-display text-[1.75rem] font-medium tracking-[-0.03em] text-ink">Safe campus</h2>
            <p class="text-base leading-relaxed text-prose">Each campus has a focal person for HEC’s policy on protection against sexual harassment.</p>
            <p class="mt-4 text-base text-vu"><a href="{{ route('about.page', 'harassment-policy') }}" class="text-link">Policy and contacts</a></p>
        </div>
    </div>
</section>
