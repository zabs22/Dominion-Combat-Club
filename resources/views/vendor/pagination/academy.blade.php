@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination" class="flex flex-col items-center justify-between gap-5 border-t border-border pt-8 sm:flex-row">
        <p class="text-xs uppercase tracking-[0.16em] text-foreground-muted">
            @if ($paginator->firstItem())
                Showing <span class="text-foreground">{{ $paginator->firstItem() }}</span>–<span class="text-foreground">{{ $paginator->lastItem() }}</span>
                of <span class="text-foreground">{{ $paginator->total() }}</span>
            @else
                {{ $paginator->count() }} results
            @endif
        </p>

        <ul class="flex items-center gap-1.5">
            {{-- Previous --}}
            <li>
                @if ($paginator->onFirstPage())
                    <span class="inline-flex h-11 w-11 items-center justify-center border border-border text-foreground-muted/40" aria-disabled="true" aria-label="Previous page">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 18l-6-6 6-6"/></svg>
                    </span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Previous page"
                       class="inline-flex h-11 w-11 items-center justify-center border border-border text-foreground transition-colors hover:border-white hover:bg-white/5 ring-d">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 18l-6-6 6-6"/></svg>
                    </a>
                @endif
            </li>

            {{-- Pages --}}
            @foreach ($elements as $element)
                @if (is_string($element))
                    <li><span class="inline-flex h-11 w-8 items-center justify-center text-foreground-muted" aria-disabled="true">{{ $element }}</span></li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        <li class="{{ $page == $paginator->currentPage() ? '' : 'hidden sm:block' }}">
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page" class="inline-flex h-11 min-w-11 items-center justify-center border border-accent bg-accent px-3 font-display text-lg text-white">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" aria-label="Go to page {{ $page }}"
                                   class="inline-flex h-11 min-w-11 items-center justify-center border border-border px-3 font-display text-lg text-foreground transition-colors hover:border-white hover:bg-white/5 ring-d">{{ $page }}</a>
                            @endif
                        </li>
                    @endforeach
                @endif
            @endforeach

            {{-- Next --}}
            <li>
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Next page"
                       class="inline-flex h-11 w-11 items-center justify-center border border-border text-foreground transition-colors hover:border-white hover:bg-white/5 ring-d">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 18l6-6-6-6"/></svg>
                    </a>
                @else
                    <span class="inline-flex h-11 w-11 items-center justify-center border border-border text-foreground-muted/40" aria-disabled="true" aria-label="Next page">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 18l6-6-6-6"/></svg>
                    </span>
                @endif
            </li>
        </ul>
    </nav>
@endif
