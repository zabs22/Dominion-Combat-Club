@extends('layouts.public')

@php
    $programImage = $program->image_path && file_exists(public_path('storage/' . $program->image_path))
        ? asset('storage/' . $program->image_path)
        : config('academy.images.fallback');

    if ($program->minimum_age && $program->maximum_age) {
        $ageText = "Ages {$program->minimum_age} to {$program->maximum_age}";
    } elseif ($program->minimum_age) {
        $ageText = "Ages {$program->minimum_age} and up";
    } elseif ($program->maximum_age) {
        $ageText = "Up to age {$program->maximum_age}";
    } else {
        $ageText = 'All ages welcome';
    }

    $nextSession = $upcomingSessions->first();
@endphp

@section('content')
    {{-- Program hero --}}
    <section class="relative -mt-16 flex min-h-[78svh] flex-col overflow-hidden bg-background md:-mt-20" aria-labelledby="program-heading">
        <div class="absolute inset-0" data-parallax="0.15" aria-hidden="true">
            @if ($programImage)
                <img src="{{ $programImage }}" alt="" fetchpriority="high" decoding="async"
                     class="hero-media h-full w-full object-cover">
            @else
                <x-public.hero-art :word="$program->name" />
            @endif
        </div>
        <div class="absolute inset-0 bg-gradient-to-r from-background via-background/75 to-background/20" aria-hidden="true"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-background via-background/30 to-background/60" aria-hidden="true"></div>
        <div class="grain pointer-events-none absolute inset-0" aria-hidden="true"></div>

        <x-public.container class="relative z-10 flex w-full flex-1 flex-col justify-end pb-16 pt-36 md:pb-24">
            <nav aria-label="Breadcrumb" class="hero-fade mb-8" style="--delay: 0ms">
                <ol class="flex flex-wrap items-center gap-2 text-[11px] font-medium uppercase tracking-[0.2em] text-foreground-muted">
                    <li><a href="{{ route('home') }}" class="link-u ring-d hover:text-foreground">Home</a></li>
                    <li aria-hidden="true" class="text-accent">/</li>
                    <li><a href="{{ route('programs.index') }}" class="link-u ring-d hover:text-foreground">Programs</a></li>
                    <li aria-hidden="true" class="text-accent">/</li>
                    <li aria-current="page" class="text-foreground">{{ $program->name }}</li>
                </ol>
            </nav>

            <div class="max-w-4xl">
                <p class="hero-fade inline-flex border border-white/20 bg-black/40 px-3 py-1.5 text-[10px] font-semibold uppercase tracking-[0.22em] text-foreground backdrop-blur-sm" style="--delay: 200ms">
                    {{ ucfirst($program->audience ?? 'All Levels') }}
                </p>
                <h1 id="program-heading" class="display-xl mt-6 text-foreground">
                    <span class="hero-line"><span style="--d: 0">{{ $program->name }}</span></span>
                </h1>
                <span class="hero-rule mt-8 block h-0.5 w-20 bg-accent" aria-hidden="true"></span>
                <p class="hero-fade mt-8 max-w-2xl text-base leading-relaxed text-foreground/80 md:text-lg" style="--delay: 600ms">
                    {{ $program->description ?? 'Program details coming soon.' }}
                </p>
            </div>
        </x-public.container>
    </section>

    {{-- Key facts --}}
    <section class="border-y border-border bg-background-secondary">
        <x-public.container>
            <dl class="grid divide-y divide-border md:grid-cols-3 md:divide-x md:divide-y-0" data-stagger="100">
                <div class="reveal-up py-8 md:pr-8">
                    <dt class="text-[11px] font-semibold uppercase tracking-[0.22em] text-foreground-muted">Age Group</dt>
                    <dd class="mt-2 font-display text-3xl tracking-wide text-foreground">{{ $ageText }}</dd>
                </div>
                <div class="reveal-up py-8 md:px-8">
                    <dt class="text-[11px] font-semibold uppercase tracking-[0.22em] text-foreground-muted">Experience Level</dt>
                    <dd class="mt-2 font-display text-3xl tracking-wide text-foreground">{{ ucfirst($program->audience ?? 'All levels') }}</dd>
                    <p class="mt-1 text-sm text-foreground-muted">Designed for progressive skill development.</p>
                </div>
                <div class="reveal-up py-8 md:pl-8">
                    <dt class="text-[11px] font-semibold uppercase tracking-[0.22em] text-foreground-muted">Upcoming Classes</dt>
                    <dd class="mt-2 font-display text-3xl tracking-wide text-foreground">
                        {{ $upcomingSessions->count() > 0 ? $upcomingSessions->count() . ' scheduled' : 'None yet' }}
                    </dd>
                </div>
            </dl>
        </x-public.container>
    </section>

    {{-- Benefits & curriculum --}}
    <section class="bg-background py-24 md:py-32">
        <x-public.container>
            <div class="grid gap-16 md:grid-cols-2 lg:gap-24">
                @foreach ([
                    ['01', 'Training Benefits', ['Technical skill development', 'Physical fitness & conditioning', 'Discipline & focus', 'Confidence & resilience', 'Community & camaraderie']],
                    ['02', "What You'll Learn", ['Fundamental positions and transitions', 'Core submissions and escapes', 'Self-defense applications', 'Drilling and live training safety', 'Mat etiquette and respect']],
                ] as [$num, $heading, $items])
                    <div>
                        <p class="eyebrow reveal-fade"><span class="text-foreground">{{ $num }}</span><span>{{ $heading }}</span></p>
                        <ul class="mt-8 border-t border-border" data-stagger="70">
                            @foreach ($items as $item)
                                <li class="reveal-up group flex items-center gap-5 border-b border-border py-5">
                                    <span class="h-px w-4 bg-accent transition-all duration-500 group-hover:w-8" aria-hidden="true"></span>
                                    <span class="text-base text-foreground/90 transition-colors group-hover:text-foreground md:text-lg">{{ $item }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </x-public.container>
    </section>

    {{-- Instructors --}}
    <section class="bg-background-secondary py-24 md:py-32">
        <x-public.container>
            <x-public.section-heading heading="Instructors" eyebrow="Your coaches" number="03" align="left" />
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3" data-stagger="110">
                @forelse ($instructors as $instructor)
                    <div class="reveal-up">
                        <x-public.coach-card :instructor="$instructor" />
                    </div>
                @empty
                    <p class="col-span-full border border-dashed border-border py-14 text-center text-foreground-muted">Instructor information coming soon.</p>
                @endforelse
            </div>
        </x-public.container>
    </section>

    {{-- Schedule --}}
    <section class="bg-background py-24 md:py-32">
        <x-public.container>
            <x-public.section-heading heading="Class Schedule" eyebrow="Upcoming sessions" number="04" align="left"
                                      subheading="Times shown in Addis Ababa local time." />
            @if ($upcomingSessions->count() > 0)
                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3" data-stagger="90">
                    @foreach ($upcomingSessions as $session)
                        <div class="reveal-up">
                            <x-public.schedule-card :session="$session" />
                        </div>
                    @endforeach
                </div>
            @else
                <div class="border border-dashed border-border py-14 text-center">
                    <p class="text-foreground-muted">No classes scheduled for this program at this time.</p>
                </div>
            @endif
        </x-public.container>
    </section>

    {{-- Booking CTA --}}
    <section class="grain relative overflow-hidden border-t border-border bg-background-secondary py-24 md:py-32">
        <div class="absolute inset-0 bg-[radial-gradient(50%_80%_at_50%_100%,rgba(198,40,40,0.25),transparent_70%)]" aria-hidden="true"></div>
        <x-public.container class="relative text-center">
            <div class="reveal-scale">
                <p class="eyebrow justify-center"><span>{{ $program->name }}</span></p>
                <h2 class="display-lg mx-auto mt-6 max-w-3xl text-foreground">Ready for your first class?</h2>
                <div class="mt-10">
                    @if ($nextSession && $nextSession->availableSeats() > 0)
                        <x-public.button variant="primary" size="lg" :href="route('trial.create') . '?class_session=' . $nextSession->id" :arrow="true">
                            Book Your Trial Class
                        </x-public.button>
                    @else
                        <span class="inline-flex min-h-14 items-center border border-white/15 px-8 text-sm font-semibold uppercase tracking-[0.16em] text-foreground-muted">
                            Classes Fully Booked
                        </span>
                    @endif
                </div>
            </div>
        </x-public.container>
    </section>
@endsection
