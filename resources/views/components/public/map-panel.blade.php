{{-- Stylised location panel linking to Google Maps (no external map embed) --}}
<div {{ $attributes->merge(['class' => 'reveal-scale group corner-marks relative min-h-[360px] overflow-hidden border border-border bg-background-secondary']) }}>
    <div class="absolute inset-0 bg-[linear-gradient(rgba(255,255,255,0.04)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.04)_1px,transparent_1px)] bg-[size:48px_48px]" aria-hidden="true"></div>
    <div class="absolute inset-0 bg-[radial-gradient(45%_45%_at_50%_50%,rgba(198,40,40,0.22),transparent_70%)] opacity-70 transition-opacity duration-700 group-hover:opacity-100" aria-hidden="true"></div>
    {{-- Decorative "roads" --}}
    <svg class="absolute inset-0 h-full w-full text-white/[0.07]" preserveAspectRatio="none" viewBox="0 0 400 300" fill="none" stroke="currentColor" stroke-width="6" aria-hidden="true">
        <path d="M-10 210 C 90 190, 150 120, 410 140"/>
        <path d="M120 -10 C 140 100, 200 180, 230 310"/>
        <path d="M-10 60 L 410 90" stroke-width="3"/>
    </svg>

    <a href="https://maps.google.com" target="_blank" rel="noopener noreferrer"
       class="absolute inset-0 flex flex-col items-center justify-center gap-5 ring-d">
        <span class="relative flex h-16 w-16 items-center justify-center">
            <span class="absolute inset-0 rounded-full bg-accent/25 transition-transform duration-700 group-hover:scale-150" aria-hidden="true"></span>
            <span class="relative flex h-10 w-10 items-center justify-center rounded-full bg-accent text-white shadow-[0_0_30px_rgba(198,40,40,0.6)]">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21Z"/><circle cx="12" cy="9.5" r="2.5"/></svg>
            </span>
        </span>
        <span class="link-u text-xs font-semibold uppercase tracking-[0.2em] text-foreground">
            View on Google Maps
            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17 17 7M8 7h9v9"/></svg>
        </span>
        <span class="sr-only">(opens in a new tab)</span>
    </a>
</div>
