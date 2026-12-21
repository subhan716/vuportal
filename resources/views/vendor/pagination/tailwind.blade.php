@if ($paginator->total() > 0)
    <nav role="navigation" aria-label="Pagination Navigation" class="flex flex-col sm:flex-row items-center justify-between gap-3 pt-2">
        <div class="text-xs text-slate-500">
            Showing <span class="font-bold text-slate-800">{{ $paginator->firstItem() }}</span>
            to <span class="font-bold text-slate-800">{{ $paginator->lastItem() }}</span>
            of <span class="font-bold text-slate-800">{{ $paginator->total() }}</span> results
        </div>

        <div class="inline-flex items-center gap-1 bg-white p-1 rounded-xl border border-slate-200 shadow-sm">
            @if ($paginator->onFirstPage())
                <span class="px-2.5 py-1.5 rounded-lg text-xs text-slate-300 cursor-not-allowed">&lsaquo; Prev</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="px-2.5 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:bg-slate-100 hover:text-[#0066cc] transition">&lsaquo; Prev</a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="px-2 py-1.5 text-xs text-slate-400">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="px-3 py-1.5 rounded-lg text-xs font-bold bg-[#003366] text-white shadow-sm">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:bg-blue-50 hover:text-[#0066cc] transition">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="px-2.5 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:bg-slate-100 hover:text-[#0066cc] transition">Next &rsaquo;</a>
            @else
                <span class="px-2.5 py-1.5 rounded-lg text-xs text-slate-300 cursor-not-allowed">Next &rsaquo;</span>
            @endif
        </div>
    </nav>
@endif
