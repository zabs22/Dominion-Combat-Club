@extends('layouts.public', ['title' => 'Trial booked'])

@php $start = $reservation->classSession->starts_at->timezone('Africa/Addis_Ababa'); @endphp

@section('content')
    <x-public.container class="grid items-center gap-14 py-16 md:py-24 lg:grid-cols-[1fr_26rem] lg:gap-20">
        <div>
            <h1 class="t-page">See you on the mat</h1>
            <p class="t-lead mt-6">
                Your trial is booked for {{ $start->format('l, F j') }} at {{ $start->format('g:i A') }}.
                Come ten minutes early in comfortable sports clothes, and bring water.
            </p>
            <div class="mt-10 flex flex-wrap gap-3">
                <x-public.button size="lg" :href="route('schedule.index')">See the schedule</x-public.button>
                <x-public.button size="lg" variant="outline" :href="route('home')">Back to home</x-public.button>
            </div>
        </div>
        <x-public.pass>
            <x-slot:holderLabel>Status</x-slot:holderLabel>
            <x-slot:holder>{{ $reservation->status === 'confirmed' ? 'Confirmed' : ucfirst($reservation->status) }}</x-slot:holder>
            <x-slot:session>
                <p class="text-xl font-bold">{{ $reservation->classSession->academyClass->title ?? 'Trial class' }}</p>
                <p>{{ $start->format('l, F j, g:i A') }}</p>
            </x-slot:session>
            <x-slot:stub><span>Reference</span><span>{{ $reservation->booking_reference }}</span></x-slot:stub>
        </x-public.pass>
    </x-public.container>
@endsection
