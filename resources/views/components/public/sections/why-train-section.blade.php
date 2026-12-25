@php
    // [title, description, svg path(s)] — 24x24 stroke icons
    $features = [
        ['Experienced Coaching', 'Technical instruction focused on fundamentals.',
            '<path d="M12 3 2 8l10 5 10-5-10-5Z"/><path d="M6 10.5V16c0 1.5 2.7 3 6 3s6-1.5 6-3v-5.5"/><path d="M22 8v6"/>'],
        ['Beginner-Friendly', 'No prior experience required.',
            '<path d="M7 11V7a5 5 0 0 1 10 0v4"/><rect x="4" y="11" width="16" height="10" rx="1"/><path d="M12 15v2"/>'],
        ['Structured Programs', 'Clear curriculum from fundamentals to advanced.',
            '<path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/>'],
        ['Respectful Culture', 'Training built on mutual respect and safety.',
            '<path d="M12 21s-7-4.4-9.3-9A5.5 5.5 0 0 1 12 6a5.5 5.5 0 0 1 9.3 6c-2.3 4.6-9.3 9-9.3 9Z"/>'],
        ['Personal Development', 'Build confidence, fitness, and resilience.',
            '<path d="M13 2 4 14h7l-1 8 9-12h-7l1-8Z"/>'],
        ['Community', 'Supportive team in Addis Ababa.',
            '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c.6-3.4 3.3-5.5 6.5-5.5s5.9 2.1 6.5 5.5"/><path d="M16 4.8a3.3 3.3 0 0 1 0 6.4M18.5 14.8c1.6.8 2.7 2.6 3 5.2"/>'],
    ];
@endphp

<section class="relative bg-background py-24 md:py-36">
    <x-public.container>
        <div class="mb-14 grid gap-8 md:mb-20 lg:grid-cols-2 lg:items-end">
            <div>
                <p class="eyebrow reveal-fade"><span class="text-foreground">03</span><span>Why train with us</span></p>
                <h2 class="display-lg reveal-up mt-6 text-foreground">
                    Built on the mat.<br><span class="text-foreground-muted">Proven off it.</span>
                </h2>
            </div>
            <p class="reveal-up max-w-md text-base leading-relaxed text-foreground-muted md:text-lg lg:justify-self-end" style="--reveal-delay: 120ms">
                A respectful, beginner-friendly academy focused on technical excellence.
            </p>
        </div>

        <div class="grid gap-px border border-border bg-border sm:grid-cols-2 lg:grid-cols-3" data-stagger="80">
            @foreach ($features as $i => $feature)
                <article class="reveal-up group relative overflow-hidden bg-background p-8 transition-colors duration-500 hover:bg-background-secondary md:p-10">
                    <span class="absolute inset-x-0 top-0 h-0.5 origin-left scale-x-0 bg-accent transition-transform duration-700 ease-[cubic-bezier(0.16,1,0.3,1)] group-hover:scale-x-100" aria-hidden="true"></span>
                    <span class="absolute right-6 top-6 font-display text-5xl leading-none text-white/[0.06] transition-colors duration-500 group-hover:text-white/10" aria-hidden="true">
                        {{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}
                    </span>

                    <svg class="h-11 w-11 text-foreground transition-all duration-500 group-hover:-translate-y-1 group-hover:text-accent-hover"
                         fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                        {!! $feature[2] !!}
                    </svg>

                    <h3 class="mt-10 font-display text-[2rem] leading-none tracking-wide text-foreground">{{ $feature[0] }}</h3>
                    <p class="mt-3 max-w-xs text-sm leading-relaxed text-foreground-muted">{{ $feature[1] }}</p>
                </article>
            @endforeach
        </div>
    </x-public.container>
</section>
