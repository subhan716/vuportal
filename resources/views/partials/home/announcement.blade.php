<section aria-label="Announcement" class="text-ink" style="background: {{ $announcement->look()['accent'] }}">
    <div class="shell flex flex-col gap-x-8 gap-y-2 py-5 text-base sm:flex-row sm:items-baseline">
        <p class="flex items-center gap-2 font-semibold"><x-admin.icon :name="$announcement->look()['icon']" class="h-5 w-5" /> {{ $announcement->look()['label'] }}</p>
        <p class="font-display text-xl font-semibold">{{ $announcement->title }}</p>
        @if ($announcement->when_text || $announcement->where_text)
            <p>{{ implode(', ', array_filter([$announcement->when_text, $announcement->where_text])) }}</p>
        @endif
        @if ($announcement->linkUrl())
            <a href="{{ $announcement->linkUrl() }}" class="text-link shrink-0 self-start font-medium">{{ $announcement->button_label }}</a>
        @endif
    </div>
</section>
