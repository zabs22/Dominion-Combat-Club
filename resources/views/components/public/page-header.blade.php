@props(['title', 'subtitle' => null, 'eyebrow' => null, 'outline' => null])

@php
    $pageImage = config('academy.images.page');
    $pageImageUrl = $pageImage && file_exists(public_path($pageImage)) ? asset($pageImage) : null;
@endphp

{{-- Inner-page header: pulled beneath the transparent navbar --}}
<section class="grain relative -mt-16 overflow-hidden border-b border-border bg-background-secondary pt-16 md:-mt-20 md:pt-20">
    @if ($pageImageUrl)
        <img src="{{ $pageImageUrl }}" alt="" class="hero-media absolute inset-0 h-full w-full object-cover opacity-35" aria-hidden="true">
    @endif
    <div class="grid-lines absolute inset-0" aria-hidden="true"></div>
    <div class="absolute inset-0 bg-[radial-gradient(70%_120%_at_100%_0%,rgba(198,40,40,0.22),transparent_60%)]" aria-hidden="true"></div>
    <div class="absolute inset-x-0 bottom-0 h-32 bg-gradient-to-t from-background to-transparent" aria-hidden="true"></div>

    @if ($outline)
        <span class="display-xl text-outline pointer-events-none absolute -bottom-4 right-0 select-none whitespace-nowrap leading-none md:-bottom-8" aria-hidden="true">
            {{ $outline }}
        </span>
    @endif

    <x-public.container class="relative py-20 md:py-28 lg:py-32">
        <nav aria-label="Breadcrumb" class="hero-fade mb-8" style="--delay: 0ms">
            <ol class="flex items-center gap-2 text-[11px] font-medium uppercase tracking-[0.2em] text-foreground-muted">
                <li><a href="{{ route('home') }}" class="link-u ring-d hover:text-foreground">Home</a></li>
                <li aria-hidden="true" class="text-accent">/</li>
                <li aria-current="page" class="text-foreground">{{ $eyebrow ?? $title }}</li>
            </ol>
        </nav>

        <h1 class="display-xl max-w-5xl text-foreground">
            @foreach (preg_split('/\s*\|\s*/', $title) as $i => $line)
                <span class="hero-line"><span style="--d: {{ $i }}" class="{{ $i > 0 ? 'text-accent' : '' }}">{{ $line }}</span></span>
            @endforeach
        </h1>

        @if ($subtitle)
            <p class="hero-up mt-8 max-w-xl text-base leading-relaxed text-foreground-muted md:text-lg" style="--delay: 550ms">
                {{ $subtitle }}
            </p>
        @endif

        {{ $slot }}
    </x-public.container>
</section>
