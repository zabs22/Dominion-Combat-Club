@props(['title', 'meta' => null, 'tag' => null, 'edit' => null])

{{-- One list row. The slot holds extra actions --}}
<li class="flex flex-wrap items-center gap-x-6 gap-y-3 border-b border-border py-4 last:border-b-0">
    <div class="min-w-0 flex-1 basis-60">
        <p class="font-semibold text-foreground">{{ $title }}</p>
        @if ($meta)<p class="mt-0.5 text-sm text-foreground-muted">{{ $meta }}</p>@endif
    </div>
    @if ($tag)<span class="border border-white/15 px-2.5 py-1 text-xs text-foreground-muted">{{ $tag }}</span>@endif
    <div class="flex items-center gap-5 text-sm">
        {{ $slot }}
        @if ($edit)<a href="{{ $edit }}" class="link-u text-foreground ring-d">Edit<span class="sr-only"> {{ $title }}</span></a>@endif
    </div>
</li>
