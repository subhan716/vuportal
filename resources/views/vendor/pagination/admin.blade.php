{{-- "compact" leaves out the page numbers, for narrow columns --}}
@php($compact ??= false)
@if ($paginator->hasPages() || ! $compact)
    <nav aria-label="Pages" class="flex flex-wrap items-center justify-between gap-3">
        <p class="text-muted tabular-nums">{{ $paginator->hasPages() ? $paginator->firstItem().' to '.$paginator->lastItem().' of '.$paginator->total() : $paginator->total().' in total' }}</p>
        @if ($paginator->hasPages())
            <div class="flex items-center gap-2">
                @if ($paginator->previousPageUrl())
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="admin-btn min-h-10">Previous</a>
                @else
                    <span aria-disabled="true" class="admin-btn min-h-10 opacity-50 hover:bg-surface">Previous</span>
                @endif
                @unless ($compact)
                    <ul class="flex gap-1 max-sm:hidden">
                        @foreach ($elements as $element)
                            @if (is_string($element))
                                <li class="grid h-10 w-8 place-items-center text-muted" aria-hidden="true">…</li>
                            @else
                                @foreach ($element as $page => $url)
                                    <li><a href="{{ $url }}" aria-label="Page {{ $page }}" @if ($page === $paginator->currentPage()) aria-current="page" @endif class="grid h-10 min-w-10 place-items-center rounded-md px-2 font-medium tabular-nums hover:bg-surface aria-[current=page]:bg-accent-fill aria-[current=page]:text-white">{{ $page }}</a></li>
                                @endforeach
                            @endif
                        @endforeach
                    </ul>
                @endunless
                @if ($paginator->nextPageUrl())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="admin-btn min-h-10">Next</a>
                @else
                    <span aria-disabled="true" class="admin-btn min-h-10 opacity-50 hover:bg-surface">Next</span>
                @endif
            </div>
        @endif
    </nav>
@endif
