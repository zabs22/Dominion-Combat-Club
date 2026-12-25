@extends('layouts.public')

@section('content')
    <x-public.page-header title="Class | schedule."
                          eyebrow="Schedule"
                          outline="Schedule"
                          subtitle="Weekly training sessions. Filter by program, instructor, or day." />

    <section class="bg-background py-16 md:py-24">
        <x-public.container>
            <!-- Filters -->
            <div class="panel reveal-up relative mb-14 p-5 md:p-7">
                <form method="GET" action="{{ route('schedule.index') }}">
                    <div class="grid gap-4 md:grid-cols-[1fr_1fr_1fr_auto] md:items-end">
                        <div>
                            <label for="filter-program" class="field-label">Program</label>
                            <select id="filter-program" name="program" class="field">
                                <option value="">All Programs</option>
                                @foreach ($programs as $program)
                                    <option value="{{ $program->slug }}" {{ $request->program === $program->slug ? 'selected' : '' }}>
                                        {{ $program->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="filter-instructor" class="field-label">Instructor</label>
                            <select id="filter-instructor" name="instructor" class="field">
                                <option value="">All Instructors</option>
                                @foreach ($instructors as $instructor)
                                    <option value="{{ $instructor->id }}" {{ $request->instructor == $instructor->id ? 'selected' : '' }}>
                                        {{ $instructor->user->name ?? 'Instructor' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="filter-day" class="field-label">Day</label>
                            <select id="filter-day" name="day" class="field">
                                <option value="">All Days</option>
                                @foreach ($days as $key => $day)
                                    <option value="{{ $key }}" {{ $request->day === $key ? 'selected' : '' }}>{{ $day }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <button type="submit" class="btn btn-primary w-full ring-d md:w-auto">
                                Filter
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5h18M6 12h12M10 19h4"/></svg>
                            </button>
                        </div>
                    </div>
                    @if ($request->hasAny(['program', 'instructor', 'day']))
                        <div class="mt-5 flex items-center gap-2 border-t border-border pt-4">
                            <span class="text-xs text-foreground-muted">Filters applied.</span>
                            <a href="{{ route('schedule.index') }}" class="link-u text-xs font-semibold uppercase tracking-[0.16em] text-accent-hover ring-d">
                                Clear filters
                            </a>
                        </div>
                    @endif
                </form>
            </div>

            <!-- Schedule list, grouped by day -->
            @if ($sessions->count() > 0)
                @php
                    $grouped = collect($sessions->items())->groupBy(
                        fn ($s) => $s->starts_at ? $s->starts_at->timezone('Africa/Addis_Ababa')->format('Y-m-d') : 'tbd'
                    );
                @endphp

                <div class="space-y-14">
                    @foreach ($grouped as $dateKey => $daySessions)
                        @php
                            $first = $daySessions->first()->starts_at?->timezone('Africa/Addis_Ababa');
                        @endphp
                        <div class="grid gap-6 lg:grid-cols-[12rem_1fr] lg:gap-10">
                            <div class="reveal-left lg:sticky lg:top-28 lg:self-start">
                                <p class="font-display text-5xl leading-none tracking-wide text-foreground md:text-6xl">
                                    {{ $first ? $first->format('D') : 'TBD' }}
                                </p>
                                @if ($first)
                                    <p class="mt-2 text-xs font-semibold uppercase tracking-[0.2em] text-foreground-muted">{{ $first->format('l, M j') }}</p>
                                @endif
                                <span class="mt-4 block h-0.5 w-10 bg-accent" aria-hidden="true"></span>
                            </div>
                            <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3" data-stagger="80">
                                @foreach ($daySessions as $session)
                                    <div class="reveal-up">
                                        <x-public.schedule-card :session="$session" :show-day="false" />
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="border border-dashed border-border px-6 py-20 text-center">
                    <p class="font-display text-3xl tracking-wide text-foreground">No classes match your filters.</p>
                    @if ($request->hasAny(['program', 'instructor', 'day']))
                        <div class="mt-6">
                            <x-public.button variant="primary" :href="route('schedule.index')">Clear All Filters</x-public.button>
                        </div>
                    @endif
                </div>
            @endif

            <div class="mt-14">
                {{ $sessions->links('vendor.pagination.academy') }}
            </div>
        </x-public.container>
    </section>
@endsection
