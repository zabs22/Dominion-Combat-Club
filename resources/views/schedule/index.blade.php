@extends('layouts.public', ['title' => 'Schedule'])

@php $filtered = $request->anyFilled(['program', 'instructor', 'day']); @endphp

@section('content')
    <x-public.page-header title="Class schedule" belt="coil"
                          subtitle="Each square is one place in the class. Coloured squares are taken. Times are Addis Ababa time." />

    <section class="bg-white py-12 md:py-16">
        <x-public.container>
            <form method="GET" action="{{ route('schedule.index') }}" class="mb-14 grid gap-4 md:grid-cols-[1fr_1fr_1fr_auto] md:items-end">
                <div>
                    <label for="filter-program" class="field-label">Program</label>
                    <select id="filter-program" name="program" class="field">
                        <option value="">All programs</option>
                        @foreach ($programs as $program)
                            <option value="{{ $program->slug }}" @selected($request->program === $program->slug)>{{ $program->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="filter-instructor" class="field-label">Coach</label>
                    <select id="filter-instructor" name="instructor" class="field">
                        <option value="">All coaches</option>
                        @foreach ($instructors as $instructor)
                            <option value="{{ $instructor->id }}" @selected($request->instructor == $instructor->id)>{{ $instructor->user->name ?? 'Coach' }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="filter-day" class="field-label">Day</label>
                    <select id="filter-day" name="day" class="field">
                        <option value="">Any day</option>
                        @foreach ($days as $key => $day)
                            <option value="{{ $key }}" @selected($request->day === $key)>{{ $day }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-center gap-5">
                    <x-public.button type="submit">Show classes</x-public.button>
                    @if ($filtered)<a href="{{ route('schedule.index') }}" class="link">Clear</a>@endif
                </div>
            </form>

            @forelse ($sessions->getCollection()->groupBy(fn ($s) => $s->starts_at->timezone('Africa/Addis_Ababa')->format('Y-m-d')) as $daySessions)
                @php $day = $daySessions->first()->starts_at->timezone('Africa/Addis_Ababa'); @endphp
                <section class="mb-14 grid gap-4 lg:grid-cols-[14rem_1fr] lg:gap-10">
                    <h2 class="lg:sticky lg:top-28 lg:self-start">
                        <span class="t-section block">{{ $day->isToday() ? 'Today' : $day->format('D') }}</span>
                        <span class="text-soft">{{ $day->format('F j') }}</span>
                    </h2>
                    <div>
                        @foreach ($daySessions as $session)
                            <x-public.schedule-card :session="$session" :show-day="false" />
                        @endforeach
                    </div>
                </section>
            @empty
                <p class="t-card">{{ $filtered ? 'No classes match these filters.' : 'No classes are scheduled yet.' }}</p>
                <p class="mt-3 text-soft">{{ $filtered ? 'Try another day or coach, or clear the filters.' : 'New ones are added every week.' }}</p>
            @endforelse

            {{ $sessions->links('vendor.pagination.academy') }}
        </x-public.container>
    </section>
@endsection
