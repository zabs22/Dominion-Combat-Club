@extends('layouts.public')

@section('content')
    <x-public.page-header title="Book your | free trial."
                          eyebrow="Free Trial"
                          subtitle="Take your first step onto the mats. Fill out the form below to reserve your introductory class." />

    <section class="bg-background py-16 md:py-24">
        <x-public.container>
            <div class="grid gap-14 lg:grid-cols-12 lg:gap-16">
                {{-- What to expect --}}
                <aside class="lg:col-span-4">
                    <div class="lg:sticky lg:top-32">
                        <p class="eyebrow reveal-fade"><span>What to expect</span></p>
                        <ol class="mt-8 border-t border-border" data-stagger="100">
                            @foreach ([
                                ['Choose a session', 'Pick a class that suits your schedule. Times shown in Addis Ababa local time.'],
                                ['Come as you are', 'Comfortable athletic wear. A gi is not required for your trial class.'],
                                ['Train with a coach', 'No experience needed. Our fundamentals approach is designed for complete beginners.'],
                            ] as $i => $step)
                                <li class="reveal-up grid grid-cols-[3rem_1fr] gap-3 border-b border-border py-6">
                                    <span class="font-display text-3xl leading-none text-accent-hover">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                    <div>
                                        <h2 class="font-display text-2xl leading-none tracking-wide text-foreground">{{ $step[0] }}</h2>
                                        <p class="mt-2 text-sm leading-relaxed text-foreground-muted">{{ $step[1] }}</p>
                                    </div>
                                </li>
                            @endforeach
                        </ol>
                        <x-public.belt-stripe class="reveal-fade mt-10 max-w-[12rem]" />
                    </div>
                </aside>

                {{-- Form --}}
                <div class="lg:col-span-8">
                    @if (session('success'))
                        <div class="mb-8 flex items-start gap-3 border border-success/40 bg-success/10 p-4 text-sm text-[#BFE8CF]" role="status">
                            <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            {{ session('success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mb-8 flex items-start gap-3 border border-[#EF5350]/40 bg-[#EF5350]/10 p-4 text-sm text-[#FFCDD2]" role="alert">
                            <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v5m0 3h.01M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z"/></svg>
                            Please check the highlighted fields below.
                        </div>
                    @endif

                    <form method="POST" action="{{ route('trial.store') }}" class="panel corner-marks reveal-up space-y-8 p-6 md:p-10">
                        @csrf

                        <div class="flex items-center justify-between border-b border-border pb-6">
                            <p class="font-display text-3xl leading-none tracking-wide text-foreground">Your details</p>
                            <p class="text-xs text-foreground-muted"><span class="text-accent-hover">*</span> Required</p>
                        </div>

                        <div class="grid gap-6 md:grid-cols-2">
                            <div>
                                <label for="full_name" class="field-label">
                                    Full Name <span class="text-accent-hover">*</span>
                                </label>
                                <input type="text" id="full_name" name="full_name" value="{{ old('full_name') }}"
                                       autocomplete="name"
                                       class="field @error('full_name') is-invalid @enderror"
                                       @error('full_name') aria-invalid="true" aria-describedby="full_name-error" @enderror
                                       placeholder="John Doe" required>
                                @error('full_name')
                                    <p id="full_name-error" class="field-error">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="email" class="field-label">
                                    Email <span class="text-accent-hover">*</span>
                                </label>
                                <input type="email" id="email" name="email" value="{{ old('email') }}"
                                       autocomplete="email"
                                       class="field @error('email') is-invalid @enderror"
                                       @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                                       placeholder="john@example.com" required>
                                @error('email')
                                    <p id="email-error" class="field-error">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="phone" class="field-label">
                                    Phone <span class="text-accent-hover">*</span>
                                </label>
                                <input type="tel" id="phone" name="phone" value="{{ old('phone') }}"
                                       autocomplete="tel"
                                       class="field @error('phone') is-invalid @enderror"
                                       @error('phone') aria-invalid="true" aria-describedby="phone-error" @enderror
                                       placeholder="+251 11 123 4567" required>
                                @error('phone')
                                    <p id="phone-error" class="field-error">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="experience_level" class="field-label">
                                    Previous Experience
                                </label>
                                <select id="experience_level" name="experience_level"
                                        class="field @error('experience_level') is-invalid @enderror"
                                        @error('experience_level') aria-invalid="true" aria-describedby="experience_level-error" @enderror>
                                    <option value="">Select experience level</option>
                                    <option value="none" {{ old('experience_level') === 'none' ? 'selected' : '' }}>None (Beginner)</option>
                                    <option value="beginner" {{ old('experience_level') === 'beginner' ? 'selected' : '' }}>Beginner (< 6 months)</option>
                                    <option value="intermediate" {{ old('experience_level') === 'intermediate' ? 'selected' : '' }}>Intermediate (6-24 months)</option>
                                    <option value="advanced" {{ old('experience_level') === 'advanced' ? 'selected' : '' }}>Advanced (2+ years)</option>
                                </select>
                                @error('experience_level')
                                    <p id="experience_level-error" class="field-error">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="class_session_id" class="field-label">
                                Preferred Class Session <span class="text-accent-hover">*</span>
                            </label>
                            <select name="class_session_id" id="class_session_id"
                                    class="field @error('class_session_id') is-invalid @enderror"
                                    aria-describedby="class_session_id-hint @error('class_session_id') class_session_id-error @enderror"
                                    @error('class_session_id') aria-invalid="true" @enderror
                                    required>
                                <option value="">Select a class session</option>
                                @foreach ($sessions as $session)
                                    @php $seats = $session->availableSeats(); @endphp
                                    <option value="{{ $session->id }}"
                                            {{ $seats <= 0 ? 'disabled' : '' }}
                                            {{ old('class_session_id') == $session->id ? 'selected' : '' }}>
                                        {{ $session->academyClass->title ?? 'Class' }} -
                                        {{ $session->starts_at ? $session->starts_at->timezone('Africa/Addis_Ababa')->format('l, M j, g:i A') : '--' }}
                                        @if ($seats <= 0) (Full) @elseif ($seats) ({{ $seats }} spots left) @endif
                                    </option>
                                @endforeach
                            </select>
                            @error('class_session_id')
                                <p id="class_session_id-error" class="field-error">{{ $message }}</p>
                            @enderror
                            <p id="class_session_id-hint" class="mt-2 text-xs text-foreground-muted">Times shown in Addis Ababa local time.</p>
                        </div>

                        <div>
                            <label for="additional_notes" class="field-label">Additional Notes</label>
                            <textarea id="additional_notes" name="additional_notes" rows="4"
                                      class="field @error('additional_notes') is-invalid @enderror"
                                      @error('additional_notes') aria-invalid="true" aria-describedby="additional_notes-error" @enderror
                                      placeholder="Any medical conditions, injuries, or questions?">{{ old('additional_notes') }}</textarea>
                            @error('additional_notes')
                                <p id="additional_notes-error" class="field-error">{{ $message }}</p>
                            @enderror
                        </div>

                        @if (! (Auth::check() && Auth::user()->student))
                            <div>
                                <div class="flex items-start gap-3">
                                    <input type="checkbox" name="guest_terms" id="guest_terms"
                                           class="checkbox mt-0.5"
                                           @error('guest_terms') aria-invalid="true" aria-describedby="guest_terms-error" @enderror
                                           required>
                                    <label for="guest_terms" class="cursor-pointer text-sm leading-relaxed text-foreground/85">
                                        I confirm that the information provided is accurate and I understand that trial class
                                        bookings are subject to availability.
                                    </label>
                                </div>
                                @error('guest_terms')
                                    <p id="guest_terms-error" class="field-error">{{ $message }}</p>
                                @enderror
                            </div>
                        @endif

                        <div class="border-t border-border pt-8">
                            <button type="submit" class="btn btn-primary btn-lg w-full ring-d">
                                <span>Book Your Free Trial</span>
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
                            </button>
                        </div>
                    </form>

                    <p class="mt-8 text-center text-sm text-foreground-muted">
                        Questions? Email us at <a href="mailto:hello@bjjacademy.example" class="link-u text-accent-hover hover:text-foreground">hello@bjjacademy.example</a>
                        <span class="ml-1 text-[10px] uppercase tracking-wider text-foreground-muted/70">(placeholder)</span>
                    </p>
                </div>
            </div>
        </x-public.container>
    </section>
@endsection
