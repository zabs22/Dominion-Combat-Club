@props(['programs'])

@php
    $academyLocal = config('academy.images.academy');
    $firstProgram = $programs->first();
    $introImage = match (true) {
        $academyLocal && file_exists(public_path($academyLocal)) => asset($academyLocal),
        $firstProgram && $firstProgram->image_path && file_exists(public_path('storage/' . $firstProgram->image_path)) => asset('storage/' . $firstProgram->image_path),
        default => null,
    };

    $pillars = [
        ['Discipline', 'Structured training that builds focus and consistency.'],
        ['Self-Confidence', 'Progressive skill development that builds real confidence.'],
        ['Technical Development', 'Curriculum-focused instruction from fundamentals to advanced.'],
    ];

    // Facts that are always true for the academy (no inflated numbers)
    $figures = [
        ['value' => 5, 'label' => 'Belt ranks to earn'],
        ['value' => count(config('academy.programs', [])), 'label' => 'Core programs'],
        ['value' => 3, 'label' => 'Age groups'],
        ['value' => 1, 'label' => 'Free trial class'],
    ];
@endphp

<section id="academy" class="relative scroll-mt-20 overflow-hidden bg-background py-24 md:py-36">
    <span class="display-xl text-outline pointer-events-none absolute -right-8 top-10 hidden select-none whitespace-nowrap lg:block" aria-hidden="true">Oss</span>

    <x-public.container class="relative">
        <div class="grid items-center gap-16 lg:grid-cols-12 lg:gap-20">
            {{-- Copy --}}
            <div class="lg:col-span-6">
                <p class="eyebrow reveal-fade"><span class="text-foreground">01</span><span>The Academy</span></p>

                <h2 class="display-lg reveal-up mt-6 text-foreground">
                    More than<br><span class="text-accent">martial arts.</span>
                </h2>

                <p class="reveal-up mt-8 max-w-xl text-lg leading-relaxed text-foreground md:text-xl" style="--reveal-delay: 100ms">
                    Brazilian Jiu-Jitsu is more than a sport. It is a path of discipline, confidence, and personal development.
                </p>

                <ol class="mt-12 border-t border-border" data-stagger="110">
                    @foreach ($pillars as $i => $pillar)
                        <li class="reveal-up group grid grid-cols-[3rem_1fr] gap-4 border-b border-border py-6 transition-colors duration-500 hover:border-white/25">
                            <span class="font-display text-2xl leading-none text-foreground-muted transition-colors duration-500 group-hover:text-accent-hover">
                                {{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}
                            </span>
                            <div>
                                <h3 class="font-display text-[1.75rem] leading-none tracking-wide text-foreground transition-transform duration-500 group-hover:translate-x-1">{{ $pillar[0] }}</h3>
                                <p class="mt-2 text-sm leading-relaxed text-foreground-muted">{{ $pillar[1] }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>

                <div class="reveal-up mt-10 flex flex-wrap items-center gap-x-8 gap-y-4">
                    <x-public.button variant="primary" :href="route('trial.create')" :arrow="true">
                        Start Your Trial
                    </x-public.button>
                    <a href="{{ route('programs.index') }}" class="link-u text-xs font-semibold uppercase tracking-[0.18em] text-foreground ring-d">
                        See our programs
                    </a>
                </div>
            </div>

            {{-- Visual --}}
            <div class="relative lg:col-span-6">
                <div class="reveal-right relative mx-auto max-w-lg lg:ml-auto">
                    {{-- Offset frame --}}
                    <div class="absolute -right-4 -top-4 hidden h-full w-full border border-white/10 md:block" aria-hidden="true"></div>

                    <div class="corner-marks group relative aspect-[4/5] overflow-hidden bg-surface">
                        <x-public.media :src="$introImage" alt="Students training Brazilian Jiu-Jitsu at the academy" mark="BJJ" label="Academy" glow="15% 90%" />
                        <div class="absolute inset-0 bg-gradient-to-t from-background/80 via-transparent to-transparent" aria-hidden="true"></div>
                    </div>

                    {{-- Floating belt card --}}
                    <div class="panel absolute -bottom-8 -left-4 w-64 p-5 shadow-[0_30px_60px_-20px_rgba(0,0,0,0.9)] sm:-left-10">
                        <p class="text-[10px] font-semibold uppercase tracking-[0.25em] text-foreground-muted">The path</p>
                        <p class="mt-2 font-display text-2xl leading-none tracking-wide text-foreground">White belt &rarr; Black belt</p>
                        <x-public.belt-stripe class="mt-4 h-1.5" />
                    </div>
                </div>
            </div>
        </div>

        {{-- Figures --}}
        <dl class="mt-28 grid grid-cols-2 border-l border-t border-border md:grid-cols-4" data-stagger="90">
            @foreach ($figures as $figure)
                <div class="reveal-up flex flex-col-reverse border-b border-r border-border p-6 md:p-8" x-data="countUp({{ $figure['value'] }})">
                    <dt class="mt-3text-[11px] font-semibold uppercase tracking-[0.2em] text-foreground-muted">{{ $figure['label'] }}</dt>
                    <dd class="font-display text-6xl leading-none text-foreground md:text-7xl">
                        <span x-text="String(value).padStart(2, '0')">{{ str_pad($figure['value'], 2, '0', STR_PAD_LEFT) }}</span>
                    </dd>
                </div>
            @endforeach
        </dl>
    </x-public.container>
</section>
