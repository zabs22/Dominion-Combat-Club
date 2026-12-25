@extends('layouts.public', ['title' => $program->name])

@php
    $photo = \App\Support\Photo::url($program->image_path, config('academy.images.academy'));
    $next = $upcomingSessions->first(fn ($session) => $session->availableSeats() > 0);
@endphp

@section('content')
    <section class="flood overflow-hidden">
        <x-public.container class="grid items-end gap-10 pt-10 lg:grid-cols-[1.15fr_1fr] lg:gap-16 lg:pt-16">
            <div class="pb-4 lg:pb-20">
                <a href="{{ route('programs.index') }}" class="link">All programs</a>
                <h1 class="t-page mt-8 !text-[clamp(2.6rem,6.4vw,6.2rem)]">{{ $program->name }}</h1>
                <p class="t-lead mt-6">{{ $program->description }}</p>
                <p class="mt-6 font-semibold">{{ $program->ageLabel() }}</p>
                <div class="mt-8">
                    @if ($next)
                        <x-public.button size="lg" :href="route('trial.create', ['class_session' => $next->id])">Book a free trial</x-public.button>
                        <p class="mt-3">Next free place: {{ $next->starts_at->timezone('Africa/Addis_Ababa')->format('l, M j, g:i A') }}</p>
                    @else
                        <x-public.button size="lg" variant="outline" :href="route('contact')">Ask about this program</x-public.button>
                    @endif
                </div>
            </div>
            <div class="lean-wrap" data-lean>
                <img src="{{ $photo }}" alt="{{ $program->name }} training" fetchpriority="high" class="photo lean aspect-[4/5] max-h-[46rem] rounded-t-md">
            </div>
        </x-public.container>
    </section>

    <section class="py-20 md:py-28">
        <x-public.container class="grid gap-14 md:grid-cols-2 lg:gap-24">
            @foreach ([
                "What you will learn" => ['Positions and how to move between them', 'Core submissions and how to escape them', 'Using technique for self-defence', 'Drilling and sparring safely', 'Mat etiquette and respect'],
                'What it does for you' => ['Real technical skill', 'Strength, mobility and stamina', 'Discipline and focus', 'Confidence under pressure', 'A team that knows your name'],
            ] as $heading => $items)
                <div>
                    <h2 class="t-section">{{ $heading }}</h2>
                    <ul class="mt-8 space-y-3 text-xl">
                        @foreach ($items as $item)<li>{{ $item }}</li>@endforeach
                    </ul>
                </div>
            @endforeach
        </x-public.container>
    </section>

    <section class="bg-white py-20 md:py-28">
        <x-public.container>
            <h2 class="t-section">Upcoming classes</h2>
            <p class="mb-10 mt-4 text-soft">Times are Addis Ababa time.</p>
            @forelse ($upcomingSessions as $session)
                <x-public.schedule-card :session="$session" />
            @empty
                <p>No classes are scheduled for this program right now. <a class="link" href="{{ route('schedule.index') }}">See all classes</a></p>
            @endforelse
        </x-public.container>
    </section>

    <x-public.sections.coaches-section :coaches="$instructors" />
@endsection
