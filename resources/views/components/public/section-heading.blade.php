@props(['heading', 'subheading' => null, 'eyebrow' => null, 'number' => null, 'align' => 'center'])

@php
    $centered = $align === 'center';
@endphp

<div {{ $attributes->merge(['class' => 'mb-14 md:mb-20 ' . ($centered ? 'text-center' : '')]) }}>
    @if ($eyebrow || $number)
        <p class="eyebrow reveal-fade {{ $centered ? 'justify-center' : '' }}">
            @if ($number)<span class="text-foreground">{{ $number }}</span>@endif
            @if ($eyebrow)<span>{{ $eyebrow }}</span>@endif
        </p>
    @endif

    <h2 class="display-lg reveal-up mt-5 text-foreground {{ $centered ? 'mx-auto max-w-4xl' : 'max-w-3xl' }}">
        {{ $heading }}
    </h2>

    @if ($subheading)
        <p class="reveal-up mt-6 text-base leading-relaxed text-foreground-muted md:text-lg {{ $centered ? 'mx-auto max-w-[600px]' : 'max-w-xl' }}"
           style="--reveal-delay: 120ms">
            {{ $subheading }}
        </p>
    @endif
</div>
