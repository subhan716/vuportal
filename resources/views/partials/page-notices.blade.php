@php([$datedItems, $links] = $importantDates->partition(fn ($item): bool => filled($item->date_label)))
<section aria-label="Notices" class="border-t border-rule bg-paper">
    <div class="shell grid gap-x-10 gap-y-12 py-14 lg:grid-cols-12 lg:py-20">
        @if ($datedItems->isNotEmpty())
            <div class="lg:col-span-7">
                <h2 class="font-display text-2xl font-medium tracking-[-0.03em] text-ink">{{ $labels->text('notices_dates_title') }}</h2>
                <dl class="mt-5 grid gap-x-10 text-base sm:grid-cols-2">
                    @foreach ($datedItems as $item)
                        <div class="border-t border-rule py-3">
                            <dt class="text-[15px] text-prose">{{ Str::title(str_replace('-', ' ', $item->date_label)) }}</dt>
                            <dd class="font-medium text-ink">
                                @if ($item->url)
                                    <a href="{{ $item->url }}" target="_blank" rel="noopener" class="text-link">{{ $item->title }}</a>
                                @else
                                    {{ $item->title }}
                                @endif
                            </dd>
                        </div>
                    @endforeach
                </dl>
            </div>
        @endif
        <div class="lg:col-span-4 lg:col-start-9">
            <h2 class="font-display text-2xl font-medium tracking-[-0.03em] text-ink">{{ $labels->text('notices_links_title') }}</h2>
            <ul class="mt-5 border-b border-rule text-base font-medium text-ink">
                @foreach ($links as $item)
                    <li class="border-t border-rule">
                        @if ($item->url)
                            <a href="{{ $item->url }}" target="_blank" rel="noopener" class="flex min-h-12 items-center justify-between gap-4 py-2 transition-colors hover:text-vu">{{ $item->title }} <x-arrow /></a>
                        @else
                            <span class="block py-3">{{ $item->title }}</span>
                        @endif
                    </li>
                @endforeach
                <li class="border-t border-rule"><a href="{{ route('about.page', 'harassment-policy') }}" class="flex min-h-12 items-center justify-between gap-4 py-2 transition-colors hover:text-vu">{{ $labels->text('notices_policy_link') }} <x-arrow /></a></li>
                @isset($social['Facebook'])
                    <li class="border-t border-rule"><a href="{{ $social['Facebook']['url'] }}" target="_blank" rel="noopener" class="flex min-h-12 items-center justify-between gap-4 py-2 transition-colors hover:text-vu">{{ $labels->text('notices_facebook_link') }} <x-arrow /></a></li>
                @endisset
            </ul>
        </div>
    </div>
</section>
