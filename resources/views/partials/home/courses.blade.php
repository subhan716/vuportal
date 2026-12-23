<section id="courses" class="bg-white">
    <div class="shell section-space grid gap-12 lg:grid-cols-12 lg:gap-x-10">
        <div class="lg:col-span-4">
            <div data-reveal="up" class="lg:sticky lg:top-32">
                <h2 class="heading-section text-ink">{{ $content->text('courses_title') }}</h2>
                <p class="lede mt-6 max-w-[36ch] text-prose">{{ $content->text('courses_text') }}</p>
            </div>
        </div>
        <div class="lg:col-span-8">
            @if ($courses->isNotEmpty())
            <ul class="border-t border-ink">
                @foreach ($courses as $course)
                    <li data-reveal="up" class="border-b border-rule">
                        <a href="{{ route('programs.show', $course->slug) }}" class="course-row grid min-h-20 grid-cols-[1fr_auto] items-center gap-x-6 py-4 sm:grid-cols-[1fr_7rem_auto] sm:hover:px-6">
                            <span class="font-display text-[clamp(1.375rem,1.1rem+1.1vw,2rem)] leading-tight font-medium tracking-[-0.03em] text-ink transition-colors">{{ $course->title }}</span>
                            <span class="text-base text-prose transition-colors max-sm:row-start-2">{{ $course->duration }}</span>
                            <x-arrow class="text-ink max-sm:row-span-2 max-sm:row-start-1 max-sm:col-start-2" />
                        </a>
                    </li>
                @endforeach
            </ul>
            @endif
            <div data-reveal="up" class="mt-14">
                <h3 class="font-display text-2xl font-medium tracking-[-0.02em] text-ink">{{ $content->text('short_courses_title') }}</h3>
                <dl class="mt-4 grid gap-x-10 text-base sm:grid-cols-2">
                    @foreach ($admissions->pairs('short_courses') as $title => $duration)
                        <div class="flex justify-between gap-4 border-t border-rule py-3.5"><dt class="font-medium text-ink">{{ $title }}</dt><dd class="text-prose">{{ $duration }}</dd></div>
                    @endforeach
                </dl>
            </div>
        </div>
    </div>
</section>
