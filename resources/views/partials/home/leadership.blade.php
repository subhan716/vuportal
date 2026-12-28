<section id="leadership" class="bg-white">
    <div class="shell section-space">
        <div class="grid items-center gap-10 lg:grid-cols-12">
            <figure data-reveal="image" class="lg:col-span-5">
                <div class="reveal-frame overflow-hidden">
                    <x-photo :path="$content->text('ceo_photo')" :alt="$content->text('ceo_photo_alt')" :style="$content->position('ceo_photo_position')" :widths="[960, 1600]" sizes="(min-width: 1024px) 1100px, 190vw"
                             class="aspect-[5/4] w-full object-cover" />
                </div>
            </figure>
            <figure data-reveal="up" class="lg:col-span-6 lg:col-start-7">
                <blockquote class="font-display text-[clamp(1.375rem,1.1rem+1.2vw,2.125rem)] leading-[1.3] font-medium tracking-[-0.025em] text-ink justified">
                    “{{ App\Services\Highlight::first($about->paragraphs('ceo_message')[0]) }}”
                </blockquote>
                <figcaption class="mt-6 text-base text-prose">{{ $content->text('ceo_name') }}</figcaption>
                <p class="mt-7 flex flex-wrap gap-x-8 gap-y-3 text-base text-vu">
                    <a href="{{ route('about.page', 'ceo-message') }}" class="text-link">{{ $content->text('ceo_link') }}</a>
                    <a href="{{ route('about.page', 'welcome') }}" class="text-link">{{ $content->text('welcome_link') }}</a>
                </p>
            </figure>
        </div>

        <div class="mt-20 grid gap-8 lg:mt-28 lg:grid-cols-12 lg:gap-x-10">
            <div data-reveal="up" class="lg:col-span-4">
                <h2 class="font-display text-[clamp(1.75rem,1.4rem+1.4vw,2.5rem)] leading-tight font-medium tracking-[-0.03em] text-ink">{{ $content->text('affiliations_title') }}</h2>
                <p class="mt-4 text-base text-vu"><a href="{{ route('about.page', 'affiliations') }}" class="text-link">{{ $content->text('affiliations_link') }}</a></p>
            </div>
            <div data-reveal="up" class="border-t border-ink lg:col-span-8">
                @foreach ($about->affiliations() as ['name' => $name, 'description' => $description])
                    <details class="group border-b border-rule" name="affiliations" @if ($loop->first) open @endif>
                        <summary class="flex min-h-[4.5rem] cursor-pointer list-none items-center justify-between gap-4 font-display text-xl font-medium tracking-[-0.02em] text-ink transition-colors hover:text-vu">
                            {{ $name }}
                            <svg class="h-3.5 w-3.5 shrink-0 transition-transform duration-300 group-open:rotate-180" viewBox="0 0 10 10" fill="none" stroke="currentColor" aria-hidden="true"><path d="M1 3l4 4 4-4"/></svg>
                        </summary>
                        <p class="max-w-[68ch] pb-6 text-base leading-relaxed justified text-prose">{{ $loop->first ? App\Services\Highlight::first($description) : $description }}</p>
                    </details>
                @endforeach
            </div>
        </div>
    </div>
</section>
