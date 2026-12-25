@if ($paginator->hasPages())
    <nav aria-label="Pages" class="flex flex-wrap items-center justify-between gap-6 border-t-2 border-line pt-8">
        <p class="text-soft">Showing {{ $paginator->firstItem() }} to {{ $paginator->lastItem() }} of {{ $paginator->total() }} classes</p>
        <div class="flex gap-6">
            @if (! $paginator->onFirstPage())<a class="link" rel="prev" href="{{ $paginator->previousPageUrl() }}">Earlier classes</a>@endif
            @if ($paginator->hasMorePages())<a class="link" rel="next" href="{{ $paginator->nextPageUrl() }}">Later classes</a>@endif
        </div>
    </nav>
@endif
