@extends('layouts.public', ['title' => 'My classes'])

@php
    $zone = 'Africa/Addis_Ababa';
    $next = $upcoming->onFirstPage() ? $upcoming->firstWhere('classSession.status', 'scheduled')?->classSession : null;
    $start = $next?->starts_at->timezone($zone);
@endphp

@section('content')
    <x-public.page-header :title="'Hello, '.Str::before(auth()->user()->name, ' ')" belt="wave"
                          :subtitle="$next ? 'Your next class is '.$next->academyClass->title.', '.$start->format('l, F j').' at '.$start->format('g:i A').'.' : null" />

    @if (session('success'))
        <x-public.container class="pt-12"><x-public.notice /></x-public.container>
    @endif

    <section class="py-16 md:py-24" aria-labelledby="class-heading">
        <x-public.container>
            <h2 id="class-heading" class="t-section">{{ $classes->count() > 1 ? 'My classes' : 'My class' }}</h2>
            @if ($classes->isEmpty())
                <p class="t-lead mt-6">You are not registered in a class yet. Ask at the academy and we will add you.</p>
                <x-public.button class="mt-8" :href="route('contact')">Contact the academy</x-public.button>
            @else
                <ul class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($classes as $class)
                        <li class="plan plan-top flood !flex flex-col">
                            <p>{{ $class->program->name }}</p>
                            <h3 class="t-card">{{ $class->title }}</h3>
                            <p class="mt-auto">With {{ $class->instructor->user->name ?? 'a coach to be announced' }}<br>{{ $class->duration_minutes }} minutes</p>
                            <span class="rank-strip" aria-hidden="true"></span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </x-public.container>
    </section>

    <section id="schedule" class="bg-white py-16 md:py-24" aria-labelledby="schedule-heading">
        <x-public.container>
            <h2 id="schedule-heading" class="t-section">My schedule</h2>
            @if ($upcoming->isEmpty())
                <p class="t-lead mt-6">You have no classes coming up.</p>
            @else
                <p class="mt-4 text-soft">Times are Addis Ababa time.</p>
                <ul class="mt-10">
                    @foreach ($upcoming as $reservation)
                        @php
                            $session = $reservation->classSession;
                            $start = $session->starts_at->timezone($zone);
                            $cancelled = $session->status === 'cancelled';
                        @endphp
                        <li @class(['slot', 'is-full' => $cancelled])>
                            <div>
                                <p @class(['slot-time', 'line-through' => $cancelled])><time datetime="{{ $start->toIso8601String() }}">{{ $start->format('g:i A') }}</time></p>
                                <p class="text-soft">until {{ $session->ends_at->timezone($zone)->format('g:i A') }}</p>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold leading-snug">{{ $session->academyClass->title ?? 'Class' }}</h3>
                                <p class="text-soft">with {{ $session->instructor->user->name ?? 'a coach to be announced' }}</p>
                            </div>
                            <p class="font-semibold">{{ $start->isToday() ? 'Today' : $start->format('l, F j') }}</p>
                            <div class="lg:justify-self-end">
                                @if ($cancelled)<span class="tag">Class cancelled</span>
                                @elseif ($reservation->booking_type === 'trial')<span class="tag">Free trial</span>@endif
                            </div>
                        </li>
                    @endforeach
                </ul>
                <x-public.pages :items="$upcoming" />
            @endif
        </x-public.container>
    </section>

    <section class="py-16 md:py-24" aria-labelledby="payments-heading">
        <x-public.container>
            <h2 id="payments-heading" class="t-section">My payments</h2>
            @if ($payments->isEmpty())
                <p class="t-lead mt-6">No payments are recorded yet. They appear here after you pay at the academy.</p>
            @else
                <ul class="mt-10 max-w-4xl">
                    @foreach ($payments as $payment)<x-public.payment-row :payment="$payment" />@endforeach
                </ul>
            @endif
        </x-public.container>
    </section>
@endsection
