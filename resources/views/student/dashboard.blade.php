@extends('layouts.student')

@section('page-title', 'Dashboard')

@section('content')
    @php
        $upcomingList = $upcoming ?? collect();
        $next = $upcomingList->first();
        $nextStart = $next?->classSession?->starts_at?->timezone('Africa/Addis_Ababa');
    @endphp

    <div class="px-5 py-8 md:px-8 md:py-10">
        <div class="mx-auto max-w-6xl">
            {{-- Welcome banner --}}
            <section class="grain reveal-fade relative overflow-hidden border border-border bg-background-secondary p-6 md:p-10">
                <div class="absolute inset-0 bg-[radial-gradient(60%_120%_at_100%_0%,rgba(198,40,40,0.25),transparent_65%)]" aria-hidden="true"></div>
                <div class="relative flex flex-col gap-8 md:flex-row md:items-end md:justify-between">
                    <div>
                        <p class="eyebrow"><span>Welcome back</span></p>
                        <h2 class="display-lg mt-5 text-foreground">{{ auth()->user()->name ?? 'Student' }}</h2>
                        @if ($nextStart)
                            <p class="mt-4 text-sm text-foreground-muted md:text-base">
                                Next class: <span class="text-foreground">{{ $next->classSession->academyClass->title ?? 'Class' }}</span>
                                &middot; {{ $nextStart->format('l, M j \a\t g:i A') }}
                            </p>
                        @else
                            <p class="mt-4 text-sm text-foreground-muted md:text-base">No upcoming classes booked.</p>
                        @endif
                    </div>
                    <x-public.button variant="primary" :href="route('schedule.index')" :arrow="true">Browse Schedule</x-public.button>
                </div>
            </section>

            {{-- Stats --}}
            <dl class="mt-6 grid gap-px border border-border bg-border sm:grid-cols-3" data-stagger="90">
                @foreach ([
                    ['Active Reservations', $activeReservations, 'Current'],
                    ['Classes Attended', $totalAttended, 'Classes'],
                    ['Upcoming', $upcomingList->count(), 'Booked'],
                ] as [$label, $value, $unit])
                    <div class="reveal-up flex flex-col-reverse bg-background p-6 md:p-8">
                        <dt class="mt-3 text-[11px] font-semibold uppercase tracking-[0.2em] text-foreground-muted">{{ $label }}</dt>
                        <dd class="flex items-baseline gap-2">
                            <span class="font-display text-6xl leading-none text-foreground" x-data="countUp({{ (int) $value }})" x-text="value">{{ $value }}</span>
                            <span class="text-xs uppercase tracking-[0.16em] text-foreground-muted">{{ $unit }}</span>
                        </dd>
                    </div>
                @endforeach
            </dl>

            <div class="mt-6 grid gap-6 lg:grid-cols-2">
                {{-- Upcoming --}}
                <section class="panel reveal-up p-6 md:p-8">
                    <div class="flex items-center justify-between border-b border-border pb-5">
                        <h2 class="font-display text-2xl leading-none tracking-wide text-foreground">Upcoming Classes</h2>
                        @if (Route::has('student.reservations.index'))
                            <a href="{{ route('student.reservations.index') }}" class="link-u text-[11px] font-semibold uppercase tracking-[0.16em] text-foreground-muted hover:text-foreground ring-d">View all</a>
                        @endif
                    </div>
                    @if ($upcomingList->isNotEmpty())
                        <ul>
                            @foreach ($upcomingList as $reservation)
                                <x-student.reservation-row :reservation="$reservation" />
                            @endforeach
                        </ul>
                    @else
                        <p class="py-10 text-center text-sm text-foreground-muted">No upcoming classes.</p>
                    @endif
                </section>

                {{-- Recent Activity --}}
                <section class="panel reveal-up p-6 md:p-8" style="--reveal-delay: 100ms">
                    <div class="border-b border-border pb-5">
                        <h2 class="font-display text-2xl leading-none tracking-wide text-foreground">Recent Activity</h2>
                    </div>
                    @if ($recentActivity->isNotEmpty())
                        <ul>
                            @foreach ($recentActivity as $reservation)
                                <x-student.reservation-row :reservation="$reservation" />
                            @endforeach
                        </ul>
                    @else
                        <p class="py-10 text-center text-sm text-foreground-muted">No recent activity.</p>
                    @endif
                </section>
            </div>
        </div>
    </div>
@endsection
