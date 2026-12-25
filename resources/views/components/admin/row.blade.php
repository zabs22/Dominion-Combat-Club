@props(['title', 'meta' => null, 'tag' => null, 'edit' => null])

{{-- One list row. The slot holds extra actions --}}
<li class="flex flex-wrap items-center gap-x-8 gap-y-3 border-t-2 border-line py-5">
    <div class="min-w-0 flex-1 basis-60">
        <p class="text-xl font-bold leading-snug break-words">{{ $title }}</p>
        @if ($meta)<p class="mt-0.5 text-soft">{{ $meta }}</p>@endif
    </div>
    @if ($tag)<span class="tag">{{ $tag }}</span>@endif
    <div class="flex items-center gap-6">
        {{ $slot }}
        @if ($edit)<a href="{{ $edit }}" class="link">Edit<span class="sr-only"> {{ $title }}</span></a>@endif
    </div>
</li>
