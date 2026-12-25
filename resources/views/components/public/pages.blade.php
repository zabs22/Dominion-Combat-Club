@props(['items'])

@if ($items->hasPages())
    <nav aria-label="Pages" class="flex gap-6 border-t-2 border-line pt-8">
        @if (! $items->onFirstPage())<a class="link" rel="prev" href="{{ $items->previousPageUrl() }}">Previous</a>@endif
        @if ($items->hasMorePages())<a class="link" rel="next" href="{{ $items->nextPageUrl() }}">Next</a>@endif
    </nav>
@endif
