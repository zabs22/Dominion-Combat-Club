@php
    $ctaLocal = config('academy.images.cta');
    $ctaImage = $ctaLocal && file_exists(public_path($ctaLocal))
        ? asset($ctaLocal)
        : config('academy.images.fallback');
@endphp

<section class="relative isolate overflow-hidden bg-background" aria-labelledby="trial-cta-heading">
    {{-- Photographic background, desaturated so the red accent leads --}}
    @if ($ctaImage)
        <img src="{{ $ctaImage }}" alt="" loading="lazy" decoding="async"
             class="absolute inset-0 -z-10 h-full w-full object-cover object-[center_35%] grayscale" aria-hidden="true">
    @else
        <x-public.hero-art word="Oss" class="-z-10" />
    @endif
    <div class="absolute inset-0 -z-10 bg-background/80" aria-hidden="true"></div>
    <div class="absolute inset-0 -z-10 bg-[linear-gradient(105deg,rgba(16,16,16,0.98)_20%,rgba(16,16,16,0.6)_55%,rgba(198,40,40,0.35)_100%)]" aria-hidden="true"></div>
    <div class="grain pointer-events-none absolute inset-0 -z-10" aria-hidden="true"></div>

    <x-public.belt-stripe class="absolute inset-x-0 top-0" />

    <x-public.container class="py-28 md:py-40">
        <div class="reveal-scale max-w-4xl">
            <p class="eyebrow"><span class="text-foreground">Free trial</span><span>No experience needed</span></p>
            <h2 id="trial-cta-heading" class="display-xl mt-8 text-foreground">
                Your first class<br><span class="text-accent">starts here.</span>
            </h2>
            <p class="mt-8 max-w-[560px] text-base leading-relaxed text-foreground/80 md:text-lg">
                Take your first step onto the mats. Book an introductory class and experience Brazilian Jiu-Jitsu.
            </p>
            <div class="mt-12 flex flex-col gap-3 sm:flex-row sm:gap-4">
                <x-public.button variant="primary" size="lg" :href="route('trial.create')" :arrow="true">
                    Book Your Free Trial
                </x-public.button>
                <x-public.button variant="outline" size="lg" :href="route('schedule.index')">
                    See the Schedule
                </x-public.button>
            </div>
        </div>
    </x-public.container>
</section>
