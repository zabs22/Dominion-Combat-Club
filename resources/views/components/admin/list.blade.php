@props(['items', 'empty', 'add' => null, 'addLabel' => null])

{{-- Page body for a list of rows, with an optional button to add one --}}
<div class="px-5 py-8 md:px-8 md:py-10">
    <div class="mx-auto max-w-6xl">
        @if ($add)
            <div class="mb-6"><x-public.button size="sm" :href="$add">{{ $addLabel }}</x-public.button></div>
        @endif
        <section class="panel px-5 md:px-8">
            @if ($items->isEmpty())
                <p class="py-14 text-center text-sm text-foreground-muted">{{ $empty }}</p>
            @else
                <ul>{{ $slot }}</ul>
            @endif
        </section>
        @if ($items instanceof \Illuminate\Contracts\Pagination\Paginator && $items->hasPages())
            <nav aria-label="Pages" class="mt-6 flex gap-6 text-sm">
                @if (! $items->onFirstPage())<a class="link-u ring-d" rel="prev" href="{{ $items->previousPageUrl() }}">Previous</a>@endif
                @if ($items->hasMorePages())<a class="link-u ring-d" rel="next" href="{{ $items->nextPageUrl() }}">Next</a>@endif
            </nav>
        @endif
    </div>
</div>
