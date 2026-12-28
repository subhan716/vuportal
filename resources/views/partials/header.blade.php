<header class="site-header fixed inset-x-0 top-0 z-[9999]" data-solid="{{ request()->routeIs('home') ? 'false' : 'true' }}" data-condensed="false">
    {{-- Utility bar --}}
    <div class="utility-bar on-ink hidden h-[31px] text-[13px] md:block">
        <div class="shell flex h-full items-center justify-between">
            <div class="flex items-center gap-7">
                <a href="tel:{{ $contact['campuses'][0]['phones'][0]['tel'] }}" class="whitespace-nowrap transition-colors hover:text-white">{{ $contact['campuses'][0]['phones'][0]['label'] }}</a>
                <a href="mailto:{{ $contact['email'] }}" class="transition-colors hover:text-white">{{ $contact['email'] }}</a>
            </div>
            <div class="flex items-center gap-7">
                <span>{{ $labels->text('label_code') }} {{ $contact['campuses'][0]['code'] }}</span>
                <a href="{{ $site->text('login_url') }}" target="_blank" rel="noopener" class="transition-colors hover:text-white">{{ $site->text('login_label') }}</a>
            </div>
        </div>
    </div>

    <div class="shell flex h-[72px] items-center justify-between gap-4">
        {{-- Brand --}}
        <a href="{{ route('home') }}" class="flex min-w-0 items-center gap-3">
            <img src="{{ asset($site->text('logo')) }}" alt="" width="44" height="44" class="h-11 w-11 shrink-0 rounded-full object-cover">
            <span class="font-display text-base leading-tight font-semibold tracking-[-0.02em] sm:text-lg xl:whitespace-nowrap">{{ $site->text('header_name') }}</span>
        </a>

        {{-- Desktop navigation --}}
        <nav aria-label="Main" class="hidden xl:block">
            <ul class="flex items-center">
                @foreach ($navigation as $group)
                    <li data-menu>
                        <button type="button" data-menu-button aria-expanded="false" aria-controls="menu-{{ $group['id'] }}" data-active="{{ $group['active'] ? 'true' : 'false' }}"
                                class="nav-link flex min-h-12 cursor-pointer items-center gap-2 px-3.5 text-[15px] font-medium">
                            {{ $group['label'] }}
                            <svg class="chevron h-2.5 w-2.5 opacity-70" viewBox="0 0 10 10" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M1 3l4 4 4-4"/></svg>
                        </button>
                        <div id="menu-{{ $group['id'] }}" data-open="false" class="menu-panel absolute inset-x-0 top-full border-b border-rule bg-white text-ink">
                            <div class="shell grid grid-cols-12 gap-10 pt-10 pb-14">
                                <p class="menu-item col-span-4 font-display text-[2.5rem] leading-none font-medium tracking-[-0.035em]">{{ $group['label'] }}</p>
                                <div class="col-span-8 grid grid-cols-2 gap-10">
                                    @foreach ($group['columns'] as $column)
                                        <div @class(['menu-item', 'col-span-2' => count($group['columns']) === 1]) style="--i: {{ $loop->iteration }}">
                                            @if ($column['heading'])
                                                <p class="mb-3 text-[15px] text-prose">{{ $column['heading'] }}</p>
                                            @endif
                                            <ul @class(['border-t border-rule', 'grid grid-cols-2 gap-x-10' => count($group['columns']) === 1])>
                                                @foreach ($column['links'] as $link)
                                                    <li class="border-b border-rule">
                                                        <a href="{{ $link['url'] }}" class="flex min-h-11 items-center justify-between gap-4 text-base font-medium transition-colors hover:text-vu">{{ $link['label'] }} <x-arrow class="opacity-40" /></a>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>
        </nav>

        <div class="flex items-center gap-1 sm:gap-3">
            <form action="{{ route('search') }}" method="GET" role="search" data-suggest="{{ route('search.suggestions', [], false) }}" data-suggest-all="{{ $labels->text('search_all') }}" class="relative hidden items-center border-b border-current/40 transition-colors focus-within:border-current lg:flex">
                <label for="header-search" class="sr-only">Search the site</label>
                <input id="header-search" type="search" autocomplete="off" maxlength="100" name="query" value="{{ is_string(request('query')) ? request('query') : '' }}" placeholder="{{ $labels->text('search_button') }}"
                       class="h-10 w-28 bg-transparent px-1 text-[15px] text-current outline-none placeholder:text-current placeholder:opacity-80">
                <button type="submit" aria-label="Search" class="h-10 w-9 cursor-pointer transition-opacity hover:opacity-70"><i class="fa fa-search" aria-hidden="true"></i></button>
            </form>

            <a href="{{ route('contact') }}" class="btn hidden min-h-11 border border-current px-5 whitespace-nowrap hover:border-gold hover:bg-gold hover:text-ink sm:inline-flex">{{ $site->text('contact_button') }}</a>

            {{-- Mobile and tablet menu --}}
            <div data-menu class="xl:hidden">
                <button type="button" data-menu-button aria-expanded="false" aria-controls="mobile-menu" class="burger relative flex h-11 w-11 cursor-pointer items-center justify-center">
                    <span aria-hidden="true"></span><b class="sr-only">Menu</b><span aria-hidden="true"></span>
                </button>
                <div id="mobile-menu" data-open="false" class="menu-panel on-ink absolute inset-x-0 top-full h-[calc(100dvh-72px)] overflow-y-auto overscroll-contain bg-ink text-white">
                    <div class="shell flex min-h-full flex-col py-6">
                        <form action="{{ route('search') }}" method="GET" role="search" data-suggest="{{ route('search.suggestions', [], false) }}" data-suggest-all="{{ $labels->text('search_all') }}" class="menu-item relative z-10 mb-2 flex border-b border-white/40 focus-within:border-white lg:hidden">
                            <label for="mobile-search" class="sr-only">Search the site</label>
                            <input id="mobile-search" type="search" autocomplete="off" maxlength="100" name="query" value="{{ is_string(request('query')) ? request('query') : '' }}" placeholder="{{ $labels->text('search_button') }}"
                                   class="h-12 min-w-0 flex-1 bg-transparent text-base outline-none placeholder:text-mist">
                            <button type="submit" aria-label="Search" class="h-12 w-11 cursor-pointer"><i class="fa fa-search" aria-hidden="true"></i></button>
                        </form>
                        <nav aria-label="Mobile">
                            @foreach ($navigation as $group)
                                <details class="menu-item group border-b border-white/15" name="mobile-navigation" style="--i: {{ $loop->iteration }}">
                                    <summary class="flex min-h-[4.25rem] cursor-pointer list-none items-center justify-between font-display text-[1.75rem] font-medium tracking-[-0.03em]">
                                        {{ $group['label'] }}
                                        <svg class="h-4 w-4 transition-transform duration-300 group-open:rotate-180" viewBox="0 0 10 10" fill="none" stroke="currentColor" aria-hidden="true"><path d="M1 3l4 4 4-4"/></svg>
                                    </summary>
                                    <div class="grid gap-x-10 pb-6 sm:grid-cols-2">
                                        @foreach ($group['columns'] as $column)
                                            <div>
                                                @if ($column['heading'])
                                                    <p class="pt-2 pb-1 text-[15px] text-gold">{{ $column['heading'] }}</p>
                                                @endif
                                                <ul>
                                                    @foreach ($column['links'] as $link)
                                                        <li><a href="{{ $link['url'] }}" class="flex min-h-11 items-center text-base text-slate-200 hover:text-white">{{ $link['label'] }}</a></li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endforeach
                                    </div>
                                </details>
                            @endforeach
                        </nav>
                        <div class="menu-item mt-auto flex flex-wrap gap-3 pt-8" style="--i: 5">
                            <a href="{{ route('contact') }}" class="btn flex-1 bg-white text-ink hover:bg-gold">{{ $site->text('contact_button') }}</a>
                            <a href="{{ $contact['whatsapp'] }}" target="_blank" rel="noopener" class="btn flex-1 border border-white/50 hover:border-white">{{ $labels->text('label_whatsapp') }}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
