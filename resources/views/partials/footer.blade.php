@php
    $groups = [
        'Explore' => [
            $labels->text('menu_programs') => route('home').'#programs',
            $labels->text('footer_admission') => route('admissions'),
            $labels->text('footer_facilities') => route('campus.facilities'),
            $labels->text('menu_gallery') => route('campus.gallery'),
        ],
        'Students' => [
            ...Arr::only((new App\Services\PageContent('home'))->pairs('student_links'), ['VULMS', 'VU Datesheet']),
            $labels->text('footer_student_links') => route('home').'#student-info',
            $labels->text('menu_contact') => route('contact'),
        ],
    ];
@endphp
<footer class="on-ink bg-ink text-[15px] text-slate-300">
    <div class="shell grid grid-cols-2 gap-x-6 gap-y-7 py-8 lg:grid-cols-12 lg:gap-x-8 lg:py-10">
        {{-- Identity and social --}}
        <div class="col-span-2 flex flex-col justify-between gap-3 sm:max-lg:flex-row sm:max-lg:items-center lg:col-span-4">
            <a href="{{ route('home') }}" class="flex items-center gap-4">
                <img src="{{ asset($site->text('logo')) }}" alt="" width="56" height="56" loading="lazy" class="h-14 w-14 shrink-0 rounded-full object-cover">
                <span>
                    <span class="block font-display text-xl leading-tight font-medium tracking-[-0.02em] text-white">{{ $site->text('footer_name') }}</span>
                    <span class="mt-0.5 block">{{ $site->text('footer_tagline') }}</span>
                </span>
            </a>
            <ul class="-ml-3 flex">
                @foreach ([...$social, 'WhatsApp' => ['url' => $contact['whatsapp'], 'icon' => 'fa-whatsapp']] as $label => ['url' => $url, 'icon' => $icon])
                    <li>
                        <a href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ $label }}" title="{{ $label }}" class="group flex h-10 w-10 items-center justify-center text-lg transition-colors duration-250 hover:text-gold">
                            <i class="fa {{ $icon }} transition-transform duration-300 group-hover:-translate-y-0.5" aria-hidden="true"></i>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        {{-- Campuses --}}
        <address class="col-span-2 grid grid-cols-2 gap-x-6 leading-normal not-italic lg:col-span-4">
            @foreach ($contact['campuses'] as $campus)
                <div>
                    <h2 class="font-medium text-white">{{ $campus['name'] }}</h2>
                    <p class="mt-1.5 text-sm">{{ $campus['address'] }}</p>
                    <x-phones :numbers="$campus['phones']" link="footer-link text-sm text-white" />
                </div>
            @endforeach
        </address>

        {{-- Key links --}}
        @foreach ($groups as $heading => $links)
            <nav aria-label="{{ $heading }}" class="lg:col-span-2">
                <h2 class="sr-only">{{ $heading }}</h2>
                <ul class="lg:-mt-1">
                    @foreach ($links as $label => $url)
                        <li><a href="{{ $url }}" @unless (str_starts_with($url, url('/'))) target="_blank" rel="noopener" @endunless class="footer-link">{{ $label }}</a></li>
                    @endforeach
                </ul>
            </nav>
        @endforeach
    </div>

    <div class="border-t border-white/15">
        <div class="shell flex flex-wrap items-center justify-between gap-x-8 py-2.5 text-sm max-xl:pr-22">
            <p>&copy; {{ date('Y') }} {{ $site->text('copyright') }}</p>
            <div class="flex flex-wrap gap-x-6">
                <a href="mailto:{{ $contact['email'] }}" class="footer-link">{{ $contact['email'] }}</a>
                <a href="mailto:{{ $contact['vu_email'] }}" class="footer-link">{{ $contact['vu_email'] }}</a>
            </div>
        </div>
    </div>

    <a href="#home" class="scrollup fixed right-4 bottom-4 z-50 max-xl:right-5.5 max-xl:bottom-21 flex hidden h-11 w-11 items-center justify-center border border-white/30 bg-ink text-white transition-colors hover:bg-gold hover:text-ink" aria-label="Scroll to top">
        <x-arrow class="-rotate-90" />
    </a>

    {{-- Phones and tablets: a WhatsApp chat is always one tap away --}}
    <a href="{{ $contact['whatsapp'] }}" target="_blank" rel="noopener" data-whatsapp-button aria-label="Chat with us on WhatsApp" class="fixed right-4 bottom-4 z-50 flex h-14 w-14 items-center justify-center rounded-full bg-[#1a9e50] text-white shadow-lg shadow-black/25 transition-transform active:scale-95 xl:hidden print:hidden">
        <i class="fa fa-whatsapp text-[2rem]!" aria-hidden="true"></i>
    </a>
</footer>
