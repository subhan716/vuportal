<section id="contact" class="grid bg-paper lg:grid-cols-2">
    <div data-reveal="image" class="min-h-[320px] lg:min-h-[720px]">
        <div class="reveal-frame relative h-full min-h-[320px] overflow-hidden">
            <x-photo :path="$content->text('visit_photo')" :alt="$content->text('visit_photo_alt')" :style="$content->position('visit_photo_position')" :widths="[960, 1600]" sizes="1600px"
                     class="absolute inset-0 h-full w-full object-cover" />
        </div>
    </div>
    <div class="flex flex-col justify-center px-5 py-16 md:px-10 lg:py-24 lg:pr-[max(2.5rem,calc((100vw-1320px)/2))] lg:pl-[6vw]">
        <div data-reveal="up">
            <h2 class="heading-section text-ink">{{ $content->text('visit_title') }}</h2>
            <p class="lede mt-5 max-w-[44ch] text-prose">{{ $content->text('visit_text') }}</p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('contact') }}" class="btn bg-ink text-white hover:bg-vu">{{ $content->text('visit_button') }} <x-arrow /></a>
                <a href="{{ $contact['whatsapp'] }}" target="_blank" rel="noopener" class="btn border border-ink text-ink hover:bg-ink hover:text-white"><i class="fa fa-whatsapp text-lg" aria-hidden="true"></i> {{ $labels->text('label_whatsapp') }}</a>
            </div>
        </div>
        <div class="mt-14 grid gap-8 sm:grid-cols-2">
            @foreach ($contact['campuses'] as $campus)
                <div data-reveal="up" style="--i: {{ $loop->iteration }}" class="border-t border-ink pt-5 text-base text-prose">
                    <h3 class="font-display text-xl font-medium tracking-[-0.02em] text-ink">{{ $campus['name'] }}</h3>
                    <p class="mt-2">{{ $campus['address'] }}</p>
                    <a href="tel:{{ $campus['tel'] }}" class="mt-1 inline-flex min-h-11 items-center font-semibold whitespace-nowrap text-ink transition-colors hover:text-vu">{{ $campus['phone'] }}</a><br>
                    <a href="{{ route('campus.tour', $campus['slug']) }}" class="text-link text-vu">{{ $content->text('visit_tour_link') }}</a>
                </div>
            @endforeach
        </div>
    </div>
</section>
