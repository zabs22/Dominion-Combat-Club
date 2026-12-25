@php
    // Only real, approved reviews (config/academy.php → testimonials). Never placeholder quotes.
    $testimonials = array_values(config('academy.testimonials', []));
    $count = count($testimonials);
@endphp

<section class="relative overflow-hidden bg-background py-24 md:py-36" aria-labelledby="testimonials-heading">
    <x-public.container>
        <div class="grid gap-14 lg:grid-cols-12 lg:gap-20">
            <div class="lg:col-span-5">
                <p class="eyebrow reveal-fade"><span class="text-foreground">06</span><span>Community</span></p>
                <h2 id="testimonials-heading" class="display-lg reveal-up mt-6 text-foreground">
                    Stories from<br>the mat.
                </h2>
                <p class="reveal-up mt-6 max-w-sm text-base leading-relaxed text-foreground-muted" style="--reveal-delay: 100ms">
                    Hear from members of our community.
                </p>
            </div>

            <div class="lg:col-span-7">
                @if ($count > 0)
                    {{-- Carousel --}}
                    <div x-data="carousel({{ $count }})"
                         @keydown.arrow-left="prev()"
                         @keydown.arrow-right="next()"
                         role="region"
                         aria-roledescription="carousel"
                         aria-label="Student testimonials"
                         class="reveal-up relative">
                        <svg class="h-16 w-16 text-accent" viewBox="0 0 48 48" fill="currentColor" aria-hidden="true"><path d="M20 10H8v14h8c0 5-3 8-8 9v5c9-1 12-7 12-14V10Zm20 0H28v14h8c0 5-3 8-8 9v5c9-1 12-7 12-14V10Z"/></svg>

                        <div class="relative mt-8 grid" aria-live="polite">
                            @foreach ($testimonials as $i => $t)
                                <figure class="col-start-1 row-start-1 transition-all duration-700 ease-[cubic-bezier(0.16,1,0.3,1)]"
                                        :class="index === {{ $i }} ? 'opacity-100 translate-x-0' : 'pointer-events-none opacity-0 translate-x-6'"
                                        :aria-hidden="index === {{ $i }} ? 'false' : 'true'"
                                        role="group" aria-roledescription="slide" aria-label="{{ $i + 1 }} of {{ $count }}"
                                        @if ($i > 0) x-cloak @endif>
                                    <blockquote class="font-display text-[2rem] leading-[1.05] tracking-wide text-foreground md:text-5xl">
                                        &ldquo;{{ $t['quote'] ?? '' }}&rdquo;
                                    </blockquote>
                                    <figcaption class="mt-8 flex items-center gap-4">
                                        <span class="h-px w-10 bg-accent" aria-hidden="true"></span>
                                        <span>
                                            <span class="block text-sm font-semibold text-foreground">{{ $t['name'] ?? '' }}</span>
                                            @if (! empty($t['detail']))
                                                <span class="block text-xs uppercase tracking-[0.16em] text-foreground-muted">{{ $t['detail'] }}</span>
                                            @endif
                                        </span>
                                    </figcaption>
                                </figure>
                            @endforeach
                        </div>

                        @if ($count > 1)
                            <div class="mt-12 flex items-center justify-between border-t border-border pt-6">
                                <p class="font-display text-xl tracking-wide text-foreground-muted">
                                    <span class="text-foreground" x-text="String(index + 1).padStart(2, '0')">01</span> / {{ str_pad($count, 2, '0', STR_PAD_LEFT) }}
                                </p>
                                <div class="flex gap-2">
                                    <button type="button" @click="prev()" aria-label="Previous testimonial"
                                            class="inline-flex h-12 w-12 items-center justify-center border border-border text-foreground transition-colors hover:border-white hover:bg-white/5 ring-d">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m6 6-6-6 6-6"/></svg>
                                    </button>
                                    <button type="button" @click="next()" aria-label="Next testimonial"
                                            class="inline-flex h-12 w-12 items-center justify-center border border-border text-foreground transition-colors hover:border-white hover:bg-white/5 ring-d">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
                                    </button>
                                </div>
                            </div>
                        @endif
                    </div>
                @else
                    {{-- Honest empty state: no fabricated reviews --}}
                    <div class="reveal-up panel corner-marks relative overflow-hidden p-8 md:p-12">
                        <svg class="absolute -right-4 -top-6 h-48 w-48 text-white/[0.04]" viewBox="0 0 48 48" fill="currentColor" aria-hidden="true"><path d="M20 10H8v14h8c0 5-3 8-8 9v5c9-1 12-7 12-14V10Zm20 0H28v14h8c0 5-3 8-8 9v5c9-1 12-7 12-14V10Z"/></svg>
                        <p class="relative font-display text-[2rem] leading-[1.05] tracking-wide text-foreground md:text-[2.75rem]">
                            Student reviews will appear here once approved.
                        </p>
                        <p class="relative mt-5 max-w-md text-sm leading-relaxed text-foreground-muted">
                            We only publish feedback from real members of the academy. Join a class and become part of the story.
                        </p>
                        <div class="relative mt-8">
                            <x-public.button variant="text" :href="route('trial.create')">
                                Book a free trial
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
                            </x-public.button>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </x-public.container>
</section>
