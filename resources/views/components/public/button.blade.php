@props(['variant' => 'primary', 'type' => 'button', 'href' => null, 'class' => null, 'size' => null, 'arrow' => false])

@php
    /*
     * Buttons: sharp 2px corners, uppercase tracked labels, sheen on primary,
     * arrow nudges on hover, subtle press. Variant "outline" is the secondary button.
     */
    $variants = [
        'primary' => 'btn btn-primary',
        'outline' => 'btn btn-outline',
        'ghost' => 'btn btn-ghost',
        'text' => 'link-accent',
    ];
    $sizes = ['lg' => 'btn-lg', 'sm' => 'btn-sm'];

    $classString = trim(implode(' ', array_filter([
        $variants[$variant] ?? $variants['primary'],
        $variant !== 'text' ? ($sizes[$size] ?? null) : null,
        'ring-d',
        $class,
    ])));
@endphp

@if ($href)
    <a {{ $attributes->merge(['href' => $href, 'class' => $classString]) }}>
        {{ $slot }}
        @if ($arrow)
            <svg class="btn-arrow h-4 w-4 transition-transform" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
        @endif
    </a>
@else
    <button {{ $attributes->merge(['type' => $type, 'class' => $classString]) }}>
        {{ $slot }}
        @if ($arrow)
            <svg class="btn-arrow h-4 w-4 transition-transform" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
        @endif
    </button>
@endif
