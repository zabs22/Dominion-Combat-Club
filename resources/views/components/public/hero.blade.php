@php
    $heroLocal = config('academy.images.hero');
    $heroImage = $heroLocal && file_exists(public_path($heroLocal))
        ? asset($heroLocal)
        : config('academy.images.fallback');
@endphp

<section class="relative -mt-16 flex min-h-[100svh] flex-col overflow-hidden bg-background md:-mt-20" aria-labelledby="hero-heading">
    {{-- Background photograph (zooms 1.08 → 1 on load, gentle parallax on desktop) --}}
    <div class="absolute inset-0" data-parallax="0.18" aria-hidden="true">
        @if ($heroImage)
            <img src="{{ $heroImage }}"
                 alt=""
                 fetchpriority="high"
                 decoding="async"
                 class="hero-media h-full w-full object-cover object-[62%_center] md:object-center">
        @else
            <x-public.hero-art />
        @endif
    </div>

    {{-- Overlays: legibility gradient, bottom fade, red ember, grain --}}
    <div class="absolute inset-0 bg-gradient-to-r from-background via-background/75 to-background/10" aria-hidden="true"></div>
    <div class="absolute inset-0 bg-gradient-to-t from-background via-background/20 to-background/60" aria-hidden="true"></div>
    <div class="absolute inset-0 bg-[radial-gradient(60%_50%_at_0%_100%,rgba(198,40,40,0.28),transparent_70%)]" aria-hidden="true"></div>
    <div class="grain pointer-events-none absolute inset-0" aria-hidden="true"></div>

    {{-- Vertical side label (desktop) --}}
    <p class="hero-fade absolute right-6 top-1/2 hidden origin-right -translate-y-1/2 rotate-90 text-[10px] font-semibold uppercase tracking-[0.5em] text-foreground/50 xl:block"
       style="--delay: 1400ms" aria-hidden="true">
        Discipline &nbsp;—&nbsp; Technique &nbsp;—&nbsp; Community
    </p>

    {{-- Content --}}
    <x-public.container class="relative z-10 flex w-full flex-1 flex-col justify-end pb-10 pt-28 md:pb-12 md:pt-32">
        <div class="max-w-4xl">
            <div class="mb-8 flex flex-wrap items-center gap-x-6 gap-y-3">
                <span class="hero-rule block h-0.5 w-12 bg-accent" aria-hidden="true"></span>
                <p class="hero-fade text-[11px] font-semibold uppercase tracking-[0.3em] text-foreground/80" style="--delay: 300ms">
                    Brazilian Jiu-Jitsu &middot; Addis Ababa
                </p>
                <p class="hero-fade inline-flex items-center gap-2 border border-white/15 bg-black/30 px-3 py-1.5 text-[10px] font-semibold uppercase tracking-[0.2em] text-foreground backdrop-blur-sm" style="--delay: 450ms">
                    <span class="h-1.5 w-1.5 rounded-full bg-accent-hover shadow-[0_0_10px_2px_rgba(229,57,53,0.7)]" aria-hidden="true"></span>
                    Now accepting new students
                </p>
            </div>

            <h1 id="hero-heading" class="display-xl text-foreground">
                <span class="hero-line"><span style="--d: 0">Build strength.</span></span>
                <span class="hero-line"><span style="--d: 1" class="text-accent">Master yourself.</span></span>
            </h1>

            <p class="hero-fade mt-7 max-w-lg text-base leading-relaxed text-foreground/80 md:text-lg" style="--delay: 750ms">
                Learn Brazilian Jiu-Jitsu through discipline, technical training, and a supportive community.
                Classes for adults, teens, and kids in Addis Ababa, Ethiopia.
            </p>

            <div class="mt-10 flex flex-col gap-3 sm:flex-row sm:gap-4">
                <div class="hero-up" style="--delay: 900ms">
                    <x-public.button variant="primary" size="lg" class="w-full sm:w-auto" :href="route('trial.create')" :arrow="true">
                        Book Your Free Trial
                    </x-public.button>
                </div>
                <div class="hero-up" style="--delay: 1000ms">
                    <x-public.button variant="outline" size="lg" class="w-full sm:w-auto" :href="route('programs.index')">
                        Explore Programs
                    </x-public.button>
                </div>
            </div>
        </div>

        {{-- Bottom rail: quick facts + scroll cue --}}
        <div class="hero-fade mt-12 flex items-end justify-between gap-6 border-t border-white/10 pt-6 md:mt-14" style="--delay: 1200ms">
            <dl class="grid grid-cols-3 gap-4 sm:gap-10">
                <div>
                    <dt class="text-[10px] font-semibold uppercase tracking-[0.22em] text-foreground-muted">Programs</dt>
                    <dd class="mt-1.5 font-display text-xl leading-none tracking-wide text-foreground sm:text-2xl">Gi &amp; No-Gi</dd>
                </div>
                <div>
                    <dt class="text-[10px] font-semibold uppercase tracking-[0.22em] text-foreground-muted">For</dt>
                    <dd class="mt-1.5 font-display text-xl leading-none tracking-wide text-foreground sm:text-2xl">Adults, Teens &amp; Kids</dd>
                </div>
                <div>
                    <dt class="text-[10px] font-semibold uppercase tracking-[0.22em] text-foreground-muted">First class</dt>
                    <dd class="mt-1.5 font-display text-xl leading-none tracking-wide text-accent-hover sm:text-2xl">Free trial</dd>
                </div>
            </dl>

            <a href="#academy"
               class="group hidden shrink-0 flex-col items-center gap-3 text-[10px] font-semibold uppercase tracking-[0.3em] text-foreground-muted transition-colors hover:text-foreground ring-d md:flex">
                Scroll
                <span class="scroll-cue relative block h-14 w-px overflow-hidden bg-white/20" aria-hidden="true"></span>
            </a>
        </div>
    </x-public.container>
</section>
