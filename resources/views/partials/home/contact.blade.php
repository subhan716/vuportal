<section id="contact" class="grid bg-paper lg:grid-cols-2">
    <div data-reveal="image" class="min-h-[320px] lg:min-h-[720px]">
        <div class="reveal-frame relative h-full min-h-[320px] overflow-hidden">
            <x-photo path="data1/images/slider01.jpg" alt="Curved glass front of the Virtual University building at City Tower, Sialkot" :widths="[960, 1600]" sizes="1600px"
                     class="absolute inset-0 h-full w-full object-cover object-[55%_50%]" />
        </div>
    </div>
    <div class="flex flex-col justify-center px-5 py-16 md:px-10 lg:py-24 lg:pr-[max(2.5rem,calc((100vw-1320px)/2))] lg:pl-[6vw]">
        <div data-reveal="up">
            <h2 class="heading-section text-ink">Come and see the campus</h2>
            <p class="lede mt-5 max-w-[44ch] text-prose">Visit either campus, or send us a question.</p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('contact') }}" class="btn bg-ink text-white hover:bg-vu">Ask a question <x-arrow /></a>
                <a href="{{ $contact['whatsapp'] }}" target="_blank" rel="noopener" class="btn border border-ink text-ink hover:bg-ink hover:text-white"><i class="fa fa-whatsapp text-lg" aria-hidden="true"></i> WhatsApp</a>
            </div>
        </div>
        <div class="mt-14 grid gap-8 sm:grid-cols-2">
            @foreach ($contact['campuses'] as $campus)
                <div data-reveal="up" style="--i: {{ $loop->iteration }}" class="border-t border-ink pt-5 text-base text-prose">
                    <h3 class="font-display text-xl font-medium tracking-[-0.02em] text-ink">{{ $campus['name'] }}</h3>
                    <p class="mt-2">{{ $campus['address'] }}</p>
                    <a href="tel:{{ $campus['tel'] }}" class="mt-1 inline-flex min-h-11 items-center font-semibold whitespace-nowrap text-ink transition-colors hover:text-vu">{{ $campus['phone'] }}</a><br>
                    <a href="{{ route('campus.tour', $campus['slug']) }}" class="text-link text-vu">Video tour and map</a>
                </div>
            @endforeach
        </div>
    </div>
</section>
