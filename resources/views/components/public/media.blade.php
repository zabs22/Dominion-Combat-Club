@props([
    'src' => null,        // full URL, or null to render the art-directed fallback
    'alt' => '',
    'mark' => null,       // large outlined letters shown in the fallback
    'label' => null,      // small caption in the fallback
    'zoom' => true,
    'position' => 'center',
    'glow' => '85% 10%',  // fallback red glow position, varies cards
    'eager' => false,
])

@if ($src)
    <img src="{{ $src }}"
         alt="{{ $alt }}"
         @if (! $eager) loading="lazy" @endif
         decoding="async"
         {{ $attributes->merge(['class' => 'absolute inset-0 h-full w-full object-cover ' . ($zoom ? 'media-zoom' : '')]) }}
         style="object-position: {{ $position }}">
@else
    @php [$gx, $gy] = array_pad(explode(' ', $glow), 2, '10%'); @endphp
    <div {{ $attributes->merge(['class' => 'media-fallback grain']) }}
         style="--glow-x: {{ $gx }}; --glow-y: {{ $gy }}"
         role="img"
         aria-label="{{ $alt ?: 'Image coming soon' }}">
        @if ($mark)
            <span class="media-fallback__mark" aria-hidden="true">{{ $mark }}</span>
        @endif
        @if ($label)
            <span class="absolute left-5 top-5 text-[10px] font-semibold uppercase tracking-[0.25em] text-foreground-muted/70" aria-hidden="true">{{ $label }}</span>
        @endif
    </div>
@endif
