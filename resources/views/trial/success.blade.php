@extends('layouts.public')

@section('content')
    <section class="grain relative -mt-16 overflow-hidden bg-background pt-16 md:-mt-20 md:pt-20">
        <div class="absolute inset-0 bg-[radial-gradient(50%_60%_at_50%_0%,rgba(198,40,40,0.25),transparent_70%)]" aria-hidden="true"></div>
        <div class="grid-lines absolute inset-0" aria-hidden="true"></div>

        <x-public.container class="relative max-w-2xl py-20 md:py-28">
            <div class="text-center">
                <div class="hero-up mx-auto flex h-20 w-20 items-center justify-center border border-success/40 bg-success/10" style="--delay: 0ms">
                    <svg class="h-9 w-9 text-success" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                </div>
                <p class="eyebrow hero-fade mt-10 justify-center" style="--delay: 150ms"><span>Oss</span></p>
                <h1 class="display-xl mt-5 text-foreground">
                    <span class="hero-line"><span style="--d: 0">Booking</span></span>
                    <span class="hero-line"><span style="--d: 1" class="text-accent">confirmed!</span></span>
                </h1>
                <p class="hero-fade mx-auto mt-8 max-w-md text-base leading-relaxed text-foreground-muted md:text-lg" style="--delay: 600ms">
                    Your free trial class has been successfully booked. We look forward to seeing you on the mats.
                </p>
            </div>

            <div class="panel corner-marks hero-up mt-14 p-6 md:p-8" style="--delay: 750ms">
                <h2 class="font-display text-2xl leading-none tracking-wide text-foreground">Booking Details</h2>
                <dl class="mt-6 divide-y divide-border border-t border-border text-sm">
                    <div class="flex flex-col gap-1 py-4 sm:flex-row sm:justify-between">
                        <dt class="text-foreground-muted">Booking Reference</dt>
                        <dd class="font-mono text-base tracking-wider text-foreground">{{ $reservation->booking_reference }}</dd>
                    </div>
                    <div class="flex flex-col gap-1 py-4 sm:flex-row sm:justify-between">
                        <dt class="text-foreground-muted">Class</dt>
                        <dd class="text-foreground">{{ $reservation->classSession->academyClass->title ?? 'Trial Class' }}</dd>
                    </div>
                    <div class="flex flex-col gap-1 py-4 sm:flex-row sm:justify-between">
                        <dt class="text-foreground-muted">Date & Time</dt>
                        <dd class="text-foreground">
                            {{ $reservation->classSession->starts_at->timezone('Africa/Addis_Ababa')->format('l, F j, Y \a\t g:i A') }}
                        </dd>
                    </div>
                    <div class="flex flex-col gap-1 py-4 sm:flex-row sm:justify-between">
                        <dt class="text-foreground-muted">Status</dt>
                        <dd>
                            <span class="inline-flex items-center gap-2 border border-accent-hover/40 bg-accent/10 px-2.5 py-1 text-[11px] font-semibold uppercase tracking-[0.16em] text-[#FF8A80]">
                                {{ ucfirst($reservation->status) }}
                            </span>
                        </dd>
                    </div>
                </dl>
            </div>

            <div class="hero-up mt-10 flex flex-col justify-center gap-3 sm:flex-row sm:gap-4" style="--delay: 900ms">
                <x-public.button variant="primary" :href="route('home')">Back to Home</x-public.button>
                <x-public.button variant="outline" :href="route('schedule.index')">View Full Schedule</x-public.button>
            </div>
        </x-public.container>
    </section>
@endsection
