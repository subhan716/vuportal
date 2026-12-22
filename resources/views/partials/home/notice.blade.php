<section aria-label="Next academic date" class="bg-gold text-ink">
    <div class="shell flex flex-col gap-1 py-5 text-base sm:flex-row sm:items-baseline sm:gap-6">
        <time datetime="{{ $notice->calendarDate()->toDateString() }}" class="font-display text-xl font-semibold whitespace-nowrap">{{ $notice->calendarDate()->format('j F Y') }}</time>
        @if ($notice->url)
            <a href="{{ $notice->url }}" class="text-link">{{ $notice->title }}</a>
        @else
            <p class="font-medium">{{ $notice->title }}</p>
        @endif
    </div>
</section>
