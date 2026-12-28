<div class="relative px-5 pb-6 sm:px-8 sm:pb-8">
    <div class="popup-line h-1 w-16 bg-(--accent)"></div>
    @if ($popup->when_text || $popup->where_text)
        <ul style="--step: 3" class="popup-step mt-4 flex flex-wrap gap-x-7 gap-y-2 font-semibold text-white">
            @foreach (array_filter(['calendar' => $popup->when_text, 'pin' => $popup->where_text]) as $icon => $fact)
                <li class="flex items-start gap-2.5"><x-admin.icon :name="$icon" class="mt-0.5 h-5 w-5 text-(--accent)" /> {{ $fact }}</li>
            @endforeach
        </ul>
    @endif
    @foreach (App\Services\TextLines::items((string) $popup->body) as $paragraph)
        <p style="--step: 4" class="popup-step mt-4 text-base leading-relaxed text-white/85 sm:text-[1.0625rem]">{{ $paragraph }}</p>
    @endforeach
    @if ($link)
        <a href="{{ $link }}" style="--step: 5" class="popup-step popup-button btn mt-5 bg-(--accent) text-ink hover:bg-white max-sm:w-full">{{ $popup->button_label }} <x-arrow /></a>
    @endif
    @if ($hasCampuses)
        <div style="--step: 7" class="popup-step mt-6 grid grid-cols-2 gap-x-5 border-t border-white/20 pt-5 text-[15px] sm:gap-x-8">
            @foreach ($contact['campuses'] as $campus)
                <div>
                    <p class="font-semibold text-white">{{ $campus['name'] }}</p>
                    <p class="mt-1 text-sm leading-snug text-mist">{{ $campus['address'] }}</p>
                    <x-phones :numbers="$campus['phones']" class="mt-2 font-semibold text-(--accent) tabular-nums" link="inline-block py-1 transition-colors hover:text-white" />
                </div>
            @endforeach
        </div>
    @endif
</div>
