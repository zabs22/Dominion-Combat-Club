@props(['session', 'showDay' => true])

@php
    $start = $session->starts_at->timezone('Africa/Addis_Ababa');
    $end = $session->ends_at->timezone('Africa/Addis_Ababa');
    $seats = $session->availableSeats();
    $taken = $session->capacity - $seats;
    $title = $session->academyClass->title ?? 'Class';
    // The academy registers clients in classes, so they see their own places instead of a button.
    $client = auth()->user()?->student;
    $booked = $client?->reservations->where('status', 'confirmed')->contains('class_session_id', $session->id);
@endphp

<article class="slot {{ $seats ? '' : 'is-full' }}">
    <div>
        <p class="slot-time"><time datetime="{{ $start->toIso8601String() }}">{{ $start->format('g:i A') }}</time></p>
        <p class="text-soft">{{ $showDay ? $start->format('l, M j') : 'until '.$end->format('g:i A') }}</p>
    </div>
    <div>
        <h3 class="text-xl font-bold leading-snug">{{ $title }}</h3>
        <p class="text-soft">with {{ $session->instructor->user->name ?? 'a coach to be announced' }}</p>
    </div>
    <div>
        <div class="mats" aria-hidden="true">
            @for ($i = 0; $i < min($session->capacity, 40); $i++)<i @class(['is-taken' => $i < $taken])></i>@endfor
        </div>
        <p class="mt-1.5 text-[0.9375rem]">{{ $seats ? $seats.' of '.$session->capacity.' '.Str::plural('place', $session->capacity).' free' : 'Class full' }}</p>
    </div>
    <div class="lg:justify-self-end">
        @if ($booked)
            <a href="{{ route('student.dashboard') }}" class="link">You are in this class</a>
        @elseif ($seats && ! $client)
            <x-public.button size="sm" :href="route('trial.create', ['class_session' => $session->id])" aria-label="Book {{ $title }}, {{ $start->format('l g:i A') }}">Book class</x-public.button>
        @endif
    </div>
</article>
