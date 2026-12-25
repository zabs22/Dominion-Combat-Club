@php
    $faqs = [
        ['Do I need previous martial arts experience?', 'No. Our fundamentals program is designed for complete beginners.'],
        ['What should I wear for my first class?', 'Comfortable athletic wear. A gi is not required for your trial class.'],
        ['Is Brazilian Jiu-Jitsu suitable for children?', 'Yes. We offer dedicated Kids & Teens programs.'],
        ['Can women participate?', 'Absolutely. We have women-specific classes and welcome women in all programs.'],
        ['How do I book a trial class?', 'Use the Book a Free Trial button to select your preferred session.'],
        ['What happens if a class is fully booked?', 'Select another session or join the waitlist when available.'],
    ];
@endphp

<section class="relative bg-background-secondary py-24 md:py-36" aria-labelledby="faq-heading">
    <x-public.container>
        <div class="grid gap-14 lg:grid-cols-12 lg:gap-20">
            <div class="lg:col-span-5">
                <div class="lg:sticky lg:top-32">
                    <p class="eyebrow reveal-fade"><span class="text-foreground">07</span><span>FAQ</span></p>
                    <h2 id="faq-heading" class="display-lg reveal-up mt-6 text-foreground">
                        Questions,<br>answered.
                    </h2>
                    <p class="reveal-up mt-6 max-w-sm text-base leading-relaxed text-foreground-muted" style="--reveal-delay: 100ms">
                        Everything you need to know before your first class.
                    </p>
                    @if (Route::has('contact'))
                        <a href="{{ route('contact') }}" class="link-u reveal-up mt-8 text-xs font-semibold uppercase tracking-[0.18em] text-foreground ring-d">
                            Still unsure? Contact us
                        </a>
                    @endif
                </div>
            </div>

            <div class="lg:col-span-7" x-data="{ open: null }">
                <div class="border-t border-border" data-stagger="70">
                    @foreach ($faqs as $index => $faq)
                        <div class="reveal-up border-b border-border">
                            <h3>
                                <button type="button"
                                        id="faq-trigger-{{ $index }}"
                                        aria-controls="faq-panel-{{ $index }}"
                                        :aria-expanded="open === {{ $index }} ? 'true' : 'false'"
                                        aria-expanded="false"
                                        @click="open === {{ $index }} ? open = null : open = {{ $index }}"
                                        class="group flex w-full items-center justify-between gap-6 py-6 text-left ring-d">
                                    <span class="flex items-baseline gap-5">
                                        <span class="font-display text-lg leading-none text-foreground-muted transition-colors duration-300"
                                              :class="open === {{ $index }} ? 'text-accent-hover' : ''">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                        <span class="text-base font-medium text-foreground transition-colors duration-300 group-hover:text-white md:text-lg">{{ $faq[0] }}</span>
                                    </span>
                                    <span class="relative flex h-9 w-9 shrink-0 items-center justify-center border transition-all duration-500"
                                          :class="open === {{ $index }} ? 'border-accent bg-accent' : 'border-border group-hover:border-white/40'"
                                          aria-hidden="true">
                                        <span class="absolute h-px w-3.5 bg-current text-foreground"></span>
                                        <span class="absolute h-3.5 w-px bg-current text-foreground transition-transform duration-500"
                                              :class="open === {{ $index }} ? 'rotate-90 scale-y-0' : ''"></span>
                                    </span>
                                </button>
                            </h3>
                            <div id="faq-panel-{{ $index }}"
                                 role="region"
                                 aria-labelledby="faq-trigger-{{ $index }}"
                                 class="accordion-panel"
                                 :data-open="open === {{ $index }} ? 'true' : 'false'"
                                 :aria-hidden="open === {{ $index }} ? 'false' : 'true'">
                                <div>
                                    <p class="pb-7 pl-[calc(1.25rem+1.5ch)] pr-14 text-sm leading-relaxed text-foreground-muted md:text-base">
                                        {{ $faq[1] }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </x-public.container>
</section>
