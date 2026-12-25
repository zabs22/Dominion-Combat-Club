@extends('layouts.public', ['title' => 'Book a free trial'])

@php
    $selected = old('class_session_id', request('class_session'));
    $isStudent = Auth::check() && Auth::user()->student;
    $local = fn ($session) => $session->starts_at->timezone('Africa/Addis_Ababa');
    $seats = $sessions->mapWithKeys(fn ($s) => [$s->id => $s->availableSeats()]);

    // A class linked from the schedule may be full or outside this list
    if (! ($seats[$selected] ?? 0)) {
        $selected = null;
    }

    $passData = $sessions->mapWithKeys(fn ($s) => [$s->id => [
        'title' => $s->academyClass->title ?? 'Class',
        'when' => $local($s)->format('l, F j'),
        'time' => $local($s)->format('g:i A'),
        'coach' => $s->instructor->user->name ?? null,
    ]]);
@endphp

@section('content')
    <div x-data="trialPass({{ Js::from((object) $passData->all()) }}, {{ Js::from($selected) }}, {{ Js::from(old('full_name', '')) }})">
        <x-public.container class="grid gap-14 py-14 md:py-20 lg:grid-cols-[1fr_24rem] lg:gap-20">
            <div>
                <h1 class="t-page">Book your free trial</h1>
                <p class="t-lead mt-6">Choose a class and tell us who is coming. No experience and no gi needed.</p>

                @if ($errors->any())
                    <p role="alert" class="mt-8 border-l-[10px] border-[#b3131c] bg-white p-4 font-semibold">Your class is not booked yet. Check the fields marked in red.</p>
                @endif

                <form method="POST" action="{{ route('trial.store') }}" class="mt-12 space-y-14">
                    @csrf

                    <fieldset @error('class_session_id') aria-describedby="class-error" @enderror>
                        <legend class="t-card">Pick a class</legend>
                        <p class="mt-1 text-soft">Times are Addis Ababa time.</p>
                        @error('class_session_id')<p id="class-error" class="field-error">{{ $message }}</p>@enderror

                        <div class="mt-6 max-h-[34rem] space-y-6 overflow-y-auto p-1 pr-4" tabindex="-1">
                            @forelse ($sessions->groupBy(fn ($s) => $local($s)->format('l, F j')) as $day => $daySessions)
                                <div>
                                    <p class="mb-2 font-semibold">{{ $day }}</p>
                                    <div class="grid gap-3 sm:grid-cols-2">
                                        @foreach ($daySessions as $session)
                                            <label class="pick">
                                                <input type="radio" name="class_session_id" value="{{ $session->id }}" x-model="selected" required
                                                       @checked($selected == $session->id) @disabled(! $seats[$session->id])>
                                                <span>
                                                    <strong class="block text-lg">{{ $local($session)->format('g:i A') }}</strong>
                                                    {{ $session->academyClass->title ?? 'Class' }}<br>
                                                    <span class="opacity-75">{{ $seats[$session->id] ? $seats[$session->id].' '.Str::plural('place', $seats[$session->id]).' free' : 'Full' }}</span>
                                                </span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            @empty
                                <p>No classes are open for booking right now. <a class="link" href="{{ route('contact') }}">Contact us</a> and we will find you a time.</p>
                            @endforelse
                        </div>
                    </fieldset>

                    <fieldset>
                        <legend class="t-card">Your details</legend>
                        <div class="mt-6 grid gap-6 md:grid-cols-2">
                            @foreach ([
                                ['full_name', 'Full name', 'text', 'name'],
                                ['email', 'Email', 'email', 'email'],
                                ['phone', 'Phone', 'tel', 'tel'],
                            ] as [$field, $label, $type, $autocomplete])
                                <div>
                                    <label for="{{ $field }}" class="field-label">{{ $label }}</label>
                                    <input type="{{ $type }}" id="{{ $field }}" name="{{ $field }}" value="{{ old($field) }}" autocomplete="{{ $autocomplete }}" required
                                           @if ($field === 'full_name') x-model="name" @endif
                                           class="field @error($field) is-invalid @enderror"
                                           @error($field) aria-invalid="true" aria-describedby="{{ $field }}-error" @enderror>
                                    @error($field)<p id="{{ $field }}-error" class="field-error">{{ $message }}</p>@enderror
                                </div>
                            @endforeach
                            <div>
                                <label for="experience_level" class="field-label">Experience (optional)</label>
                                <select id="experience_level" name="experience_level" class="field">
                                    <option value="">Choose one</option>
                                    @foreach (['none' => 'None yet', 'beginner' => 'Less than 6 months', 'intermediate' => '6 months to 2 years', 'advanced' => 'More than 2 years'] as $value => $label)
                                        <option value="{{ $value }}" @selected(old('experience_level') === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="md:col-span-2">
                                <label for="additional_notes" class="field-label">Injuries, conditions or questions (optional)</label>
                                <textarea id="additional_notes" name="additional_notes" rows="4" class="field @error('additional_notes') is-invalid @enderror">{{ old('additional_notes') }}</textarea>
                                @error('additional_notes')<p class="field-error">{{ $message }}</p>@enderror
                            </div>
                        </div>
                    </fieldset>

                    <div>
                        @unless ($isStudent)
                            <label class="flex max-w-xl items-start gap-3">
                                <input type="checkbox" name="guest_terms" value="1" required class="mt-1 size-5 shrink-0 accent-[var(--accent)]">
                                <span>My details are correct, and I understand that places depend on availability.</span>
                            </label>
                            @error('guest_terms')<p class="field-error">{{ $message }}</p>@enderror
                        @endunless
                        <x-public.button type="submit" size="lg" class="mt-8">Book my free trial</x-public.button>
                    </div>
                </form>
            </div>

            <aside class="hidden lg:block" aria-label="Your trial pass">
                <x-public.pass class="sticky top-32">
                    <x-slot:holder><span x-text="name || 'Your name'">Your name</span></x-slot:holder>
                    <x-slot:session>
                        <p class="text-xl font-bold" x-text="session ? session.title : 'Pick a class'">Pick a class</p>
                        <p x-text="session ? session.when + ', ' + session.time : ''"></p>
                        <p x-text="session?.coach ? 'with ' + session.coach : ''"></p>
                    </x-slot:session>
                    <x-slot:stub><span>One class</span><span>Free</span></x-slot:stub>
                </x-public.pass>
            </aside>
        </x-public.container>
    </div>
@endsection
