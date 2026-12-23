@if ($paginator->hasPages())
    <nav aria-label="Pages" class="flex flex-wrap items-center justify-between gap-6 border-t border-rule pt-6 text-base">
        <p class="text-prose">{{ $labels->text('label_range', [':first' => $paginator->firstItem(), ':last' => $paginator->lastItem(), ':total' => $paginator->total()]) }}</p>
        <ul class="flex items-center gap-1">
            @if (! $paginator->onFirstPage())
                <li><a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Previous page" class="flex h-11 w-11 items-center justify-center text-ink transition-colors hover:text-vu"><x-arrow class="-scale-x-100" /></a></li>
            @endif
            @foreach ($elements as $element)
                @if (is_string($element))
                    <li class="px-2 text-prose">{{ $element }}</li>
                @else
                    @foreach ($element as $page => $url)
                        <li><a href="{{ $url }}" aria-label="Page {{ $page }}" @if ($page === $paginator->currentPage()) aria-current="page" @endif class="flex h-11 min-w-11 items-center justify-center px-2 font-medium text-ink transition-colors hover:text-vu aria-[current=page]:bg-ink aria-[current=page]:text-white">{{ $page }}</a></li>
                    @endforeach
                @endif
            @endforeach
            @if ($paginator->hasMorePages())
                <li><a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Next page" class="flex h-11 w-11 items-center justify-center text-ink transition-colors hover:text-vu"><x-arrow /></a></li>
            @endif
        </ul>
    </nav>
@endif
